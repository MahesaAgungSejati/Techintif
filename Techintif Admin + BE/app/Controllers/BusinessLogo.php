<?php

namespace App\Controllers;

use App\Models\BusinessLogoModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class BusinessLogo extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\BusinessLogoModel';
    protected $BusinessLogoModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->BusinessLogoModel = new BusinessLogoModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['business_logo'] = $this->BusinessLogoModel->findAll();
        return view ('business_logo/index', $data);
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
        return view('business_logo/new');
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
            $uploadPath = FCPATH . 'image_business_logo';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $businesslogoData = [
                'image' => $imageName,
                'title' => $this->request->getVar('title'),
            ];

            // Simpan data ke database
            $this->BusinessLogoModel->insert($businesslogoData);

            return redirect()->to(site_url('business_logo-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $business_logo = $this->BusinessLogoModel->find($id);

        if (!$business_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("About dengan ID $id tidak ditemukan.");
        }

        $data['business_logo'] = $business_logo;
        return view('business_logo/edit', $data);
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
        $business_logo = $this->BusinessLogoModel->find($id);

        if (!$business_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_business_logo';
        $imageFile = $this->request->getFile('image');
        $imageName = $business_logo->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($business_logo->image && file_exists($uploadPath . '/' . $business_logo->image)) {
                unlink($uploadPath . '/' . $business_logo->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $business_logo_Data = [
            'image' => $imageName,
            'title' => $this->request->getVar('title') ?? $business_logo['title'], // kamu tulis $user->status

        ];

        // Update data di database
        $this->BusinessLogoModel->update($id, $business_logo_Data);

        return redirect()->to(site_url('business_logo-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $business_logo = $this->BusinessLogoModel->find($id);

        if (!$business_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_business_logo';

        // Hapus file gambar jika ada
        if ($business_logo->image && file_exists($uploadPath . '/' . $business_logo->image)) {
            unlink($uploadPath . '/' . $business_logo->image);
        }

        // Hapus data pengguna dari database
        $this->BusinessLogoModel->delete($id);

        return redirect()->to(site_url('business_logo-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readBusinessLogo()
{
    $business_logo = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $business_logo]); 
}

}
