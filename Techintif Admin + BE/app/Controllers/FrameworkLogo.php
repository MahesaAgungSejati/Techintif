<?php

namespace App\Controllers;

use App\Models\FrameworkLogoModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class FrameworkLogo extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\FrameworkLogoModel';
    protected $FrameworkLogoModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->FrameworkLogoModel = new FrameworkLogoModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['framework_logo'] = $this->FrameworkLogoModel->findAll();
        return view ('framework_logo/index', $data);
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
        return view('framework_logo/new');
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
            $uploadPath = FCPATH . 'image_framework_logo';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $frameworklogoData = [
                'image' => $imageName,
            ];

            // Simpan data ke database
            $this->FrameworkLogoModel->insert($frameworklogoData);

            return redirect()->to(site_url('framework_logo-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $framework_logo = $this->FrameworkLogoModel->find($id);

        if (!$framework_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("About dengan ID $id tidak ditemukan.");
        }

        $data['framework_logo'] = $framework_logo;
        return view('framework_logo/edit', $data);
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
        $framework_logo = $this->FrameworkLogoModel->find($id);

        if (!$framework_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_framework_logo';
        $imageFile = $this->request->getFile('image');
        $imageName = $framework_logo->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($framework_logo->image && file_exists($uploadPath . '/' . $framework_logo->image)) {
                unlink($uploadPath . '/' . $framework_logo->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $framework_logo_Data = [
            'image' => $imageName,

        ];

        // Update data di database
        $this->FrameworkLogoModel->update($id, $framework_logo_Data);

        return redirect()->to(site_url('framework_logo-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $framework_logo = $this->FrameworkLogoModel->find($id);

        if (!$framework_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_framework_logo';

        // Hapus file gambar jika ada
        if ($framework_logo->image && file_exists($uploadPath . '/' . $framework_logo->image)) {
            unlink($uploadPath . '/' . $framework_logo->image);
        }

        // Hapus data pengguna dari database
        $this->FrameworkLogoModel->delete($id);

        return redirect()->to(site_url('framework_logo-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readFrameworkLogo()
{
    $framework_logo = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $framework_logo]); 
}

}
