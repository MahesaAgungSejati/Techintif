<?php

namespace App\Controllers;

use App\Models\LogoModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Logo extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\LogoModel';
    protected $LogoModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->LogoModel = new LogoModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['logo'] = $this->LogoModel->findAll();
        return view ('logo/index', $data);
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
        return view('logo/new');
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
            $uploadPath = FCPATH . 'image_logo';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $logoData = [
                'image' => $imageName
            ];

            // Simpan data ke database
            $this->LogoModel->insert($logoData);

            return redirect()->to(site_url('logo-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $logo = $this->LogoModel->find($id);

        if (!$logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Logo dengan ID $id tidak ditemukan.");
        }

        $data['logo'] = $logo;
        return view('logo/edit', $data);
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
        $logo = $this->LogoModel->find($id);

        if (!$logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Logo dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_logo';
        $imageFile = $this->request->getFile('image');
        $imageName = $logo->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($logo->image && file_exists($uploadPath . '/' . $logo->image)) {
                unlink($uploadPath . '/' . $logo->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $logoData = [
            'image' => $imageName
        ];

        // Update data di database
        $this->LogoModel->update($id, $logoData);

        return redirect()->to(site_url('logo-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $logo = $this->LogoModel->find($id);

        if (!$logo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Logo dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_logo';

        // Hapus file gambar jika ada
        if ($logo->image && file_exists($uploadPath . '/' . $logo->image)) {
            unlink($uploadPath . '/' . $logo->image);
        }

        // Hapus data pengguna dari database
        $this->LogoModel->delete($id);

        return redirect()->to(site_url('logo-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readLogo()
    {
        $logo = $this->model->findAll();
        return $this->respond($logo);
    }
}
