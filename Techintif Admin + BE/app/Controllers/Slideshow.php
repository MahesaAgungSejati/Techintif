<?php

namespace App\Controllers;

use App\Models\SlideshowModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Slideshow extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\SlideshowModel';
    protected $SlideshowModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->SlideshowModel = new SlideshowModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['slideshow'] = $this->SlideshowModel->findAll();
        return view ('slideshow/index', $data);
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
        return view('slideshow/new');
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
            $uploadPath = FCPATH . 'image_slideshow';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $slideshowData = [
                'image' => $imageName,
                'title' => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
            ];

            // Simpan data ke database
            $this->SlideshowModel->insert($slideshowData);

            return redirect()->to(site_url('slideshow-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $slideshow = $this->SlideshowModel->find($id);

        if (!$slideshow) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Slideshow dengan ID $id tidak ditemukan.");
        }

        $data['slideshow'] = $slideshow;
        return view('slideshow/edit', $data);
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
        $slideshow = $this->SlideshowModel->find($id);

        if (!$slideshow) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Slideshow dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_slideshow';
        $imageFile = $this->request->getFile('image');
        $imageName = $slideshow->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($slideshow->image && file_exists($uploadPath . '/' . $slideshow->image)) {
                unlink($uploadPath . '/' . $slideshow->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $slideshowData = [
            'image' => $imageName,
            'title' => $this->request->getVar('title') ?? $user->title, // Jika input kosong, gunakan data lama
            'description' => $this->request->getVar('description') ?? $user->description,
        ];

        // Update data di database
        $this->SlideshowModel->update($id, $slideshowData);

        return redirect()->to(site_url('slideshow-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $slideshow = $this->SlideshowModel->find($id);

        if (!$slideshow) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Slideshow dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_slideshow';

        // Hapus file gambar jika ada
        if ($slideshow->image && file_exists($uploadPath . '/' . $slideshow->image)) {
            unlink($uploadPath . '/' . $slideshow->image);
        }

        // Hapus data pengguna dari database
        $this->SlideshowModel->delete($id);

        return redirect()->to(site_url('slideshow-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readSlideshow()
{
    $slideshow = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $slideshow]); 
}

}
