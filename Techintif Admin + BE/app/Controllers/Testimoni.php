<?php

namespace App\Controllers;

use App\Models\TestimoniModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Testimoni extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\TestimoniModel';
    protected $TestimoniModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->TestimoniModel = new TestimoniModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['testimoni'] = $this->TestimoniModel->findAll();
        return view ('testimoni/index', $data);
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
        return view('testimoni/new');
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
            $uploadPath = FCPATH . 'image_testimoni';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $testimoniData = [
                'image' => $imageName,
                'name' => $this->request->getVar('name'),
                'position' => $this->request->getVar('position'),
                'testimoni' => $this->request->getVar('testimoni'),
            ];

            // Simpan data ke database
            $this->TestimoniModel->insert($testimoniData);

            return redirect()->to(site_url('testimoni-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $testimoni = $this->TestimoniModel->find($id);

        if (!$testimoni) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Testimoni dengan ID $id tidak ditemukan.");
        }

        $data['testimoni'] = $testimoni;
        return view('testimoni/edit', $data);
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
        $testimoni = $this->TestimoniModel->find($id);

        if (!$testimoni) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Testimoni dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_testimoni';
        $imageFile = $this->request->getFile('image');
        $imageName = $testimoni->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($testimoni->image && file_exists($uploadPath . '/' . $testimoni->image)) {
                unlink($uploadPath . '/' . $testimoni->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $testimoniData = [
            'image' => $imageName,
            'name' => $this->request->getVar('name') ?? $user->name, // Jika input kosong, gunakan data lama
            'position' => $this->request->getVar('position') ?? $user->position,
            'testimoni' => $this->request->getVar('testimoni') ?? $user->testimoni,
        ];

        // Update data di database
        $this->TestimoniModel->update($id, $testimoniData);

        return redirect()->to(site_url('testimoni-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $testimoni = $this->TestimoniModel->find($id);

        if (!$testimoni) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Testimoni dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_testimoni';

        // Hapus file gambar jika ada
        if ($testimoni->image && file_exists($uploadPath . '/' . $testimoni->image)) {
            unlink($uploadPath . '/' . $testimoni->image);
        }

        // Hapus data pengguna dari database
        $this->TestimoniModel->delete($id);

        return redirect()->to(site_url('testimoni-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readTestimoni()
{
    $testimoni = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $testimoni]); 
}

}
