<?php

namespace App\Controllers;

use App\Models\TopLogoModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class TopLogo extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\TopLogoModel';
    protected $TopLogoModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->TopLogoModel = new TopLogoModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['top_logo'] = $this->TopLogoModel->findAll();
        return view ('top_logo/index', $data);
    }

    /**
     * Present a view to present a specific resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Present a view to present a new single resource object.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        return view('top_logo/new');
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $imageFile = $this->request->getFile('image'); // Variabel asli untuk file

        if ($imageFile !== null && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $uploadPath = FCPATH . 'image_top_logo';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $toplogoData = [
                'image' => $imageName,
                'status' => $this->request->getVar('status'),
            ];

            // Simpan data ke database
            $this->TopLogoModel->insert($toplogoData);

            return redirect()->to(site_url('top_logo-tabel'))->with('success', 'Data Berhasil Disimpan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to upload image.');
        }
    }

    /**
     * Present a view to edit the properties of a specific resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        $top_logo = $this->TopLogoModel->find($id);

        if (!$top_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("About dengan ID $id tidak ditemukan.");
        }

        $data['top_logo'] = $top_logo;
        return view('top_logo/edit', $data);
    }

    /**
     * Process the updating, full or partial, of a specific resource object.
     * This should be a POST.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $top_logo = $this->TopLogoModel->find($id);

        if (!$top_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_top_logo';
        $imageFile = $this->request->getFile('image');
        $imageName = $top_logo->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($top_logo->image && file_exists($uploadPath . '/' . $top_logo->image)) {
                unlink($uploadPath . '/' . $top_logo->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $top_logo_Data = [
            'image' => $imageName,
            'status' => $this->request->getVar('status') ?? $top_logo['status'] // kamu tulis $user->status

        ];

        // Update data di database
        $this->TopLogoModel->update($id, $top_logo_Data);

        return redirect()->to(site_url('top_logo-tabel'))->with('success', 'Data Berhasil Diperbarui');
    }

    /**
     * Present a view to confirm the deletion of a specific resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function remove($id = null)
    {
        //
    }

    /**
     * Process the deletion of a specific resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $top_logo = $this->TopLogoModel->find($id);

        if (!$top_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_top_logo';

        // Hapus file gambar jika ada
        if ($top_logo->image && file_exists($uploadPath . '/' . $top_logo->image)) {
            unlink($uploadPath . '/' . $top_logo->image);
        }

        // Hapus data pengguna dari database
        $this->TopLogoModel->delete($id);

        return redirect()->to(site_url('top_logo-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readTopLogo()
{
    $top_logo = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $top_logo]); 
}

}
