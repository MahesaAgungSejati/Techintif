<?php

namespace App\Controllers;

use App\Models\ServiceLogoModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class ServiceLogo extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\ServiceLogoModel';
    protected $ServiceLogoModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->ServiceLogoModel = new ServiceLogoModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['service_logo'] = $this->ServiceLogoModel->findAll();
        return view ('service_logo/index', $data);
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
        return view('service_logo/new');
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
            $uploadPath = FCPATH . 'image_service_logo';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $servicelogoData = [
                'image' => $imageName,
                'title' => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
            ];

            // Simpan data ke database
            $this->ServiceLogoModel->insert($servicelogoData);

            return redirect()->to(site_url('service_logo-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $service_logo = $this->ServiceLogoModel->find($id);

        if (!$service_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("About dengan ID $id tidak ditemukan.");
        }

        $data['service_logo'] = $service_logo;
        return view('service_logo/edit', $data);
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
        $service_logo = $this->ServiceLogoModel->find($id);

        if (!$service_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_service_logo';
        $imageFile = $this->request->getFile('image');
        $imageName = $service_logo->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($service_logo->image && file_exists($uploadPath . '/' . $service_logo->image)) {
                unlink($uploadPath . '/' . $service_logo->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $service_logo_Data = [
            'image' => $imageName,
            'title' => $this->request->getVar('title') ?? $service_logo['title'], // kamu tulis $user->status
            'description' => $this->request->getVar('description') ?? $service_logo['description'] // kamu tulis $user->status

        ];

        // Update data di database
        $this->ServiceLogoModel->update($id, $service_logo_Data);

        return redirect()->to(site_url('service_logo-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $service_logo = $this->ServiceLogoModel->find($id);

        if (!$service_logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_service_logo';

        // Hapus file gambar jika ada
        if ($service_logo->image && file_exists($uploadPath . '/' . $service_logo->image)) {
            unlink($uploadPath . '/' . $service_logo->image);
        }

        // Hapus data pengguna dari database
        $this->ServiceLogoModel->delete($id);

        return redirect()->to(site_url('service_logo-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readServiceLogo()
{
    $service_logo = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $service_logo]); 
}

}
