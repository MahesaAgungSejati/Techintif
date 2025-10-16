<?php

namespace App\Controllers;

use App\Models\AboutModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class About extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\AboutModel';
    protected $AboutModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->AboutModel = new AboutModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['about'] = $this->AboutModel->findAll();
        return view ('about/index', $data);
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
        return view('about/new');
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
            $uploadPath = FCPATH . 'image_about';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $aboutData = [
                'image' => $imageName,
                'title' => $this->request->getVar('title'),
                'content' => $this->request->getVar('content'),
                'visi' => $this->request->getVar('visi'),
                'misi' => $this->request->getVar('misi'),
            ];

            // Simpan data ke database
            $this->AboutModel->insert($aboutData);

            return redirect()->to(site_url('about-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $about = $this->AboutModel->find($id);

        if (!$about) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("About dengan ID $id tidak ditemukan.");
        }

        $data['about'] = $about;
        return view('about/edit', $data);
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
        $about = $this->AboutModel->find($id);

        if (!$about) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_about';
        $imageFile = $this->request->getFile('image');
        $imageName = $about->image;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            if ($about->image && file_exists($uploadPath . '/' . $about->image)) {
                unlink($uploadPath . '/' . $about->image);
            }

            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $aboutData = [
            'image' => $imageName,
            'title' => $this->request->getVar('title') ?? $user->title, // Jika input kosong, gunakan data lama
            'content' => $this->request->getVar('content') ?? $user->content,
            'visi' => $this->request->getVar('visi') ?? $user->visi,
            'misi' => $this->request->getVar('misi') ?? $user->misi,
        ];

        // Update data di database
        $this->AboutModel->update($id, $aboutData);

        return redirect()->to(site_url('about-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $about = $this->AboutModel->find($id);

        if (!$about) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("about dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_about';

        // Hapus file gambar jika ada
        if ($about->image && file_exists($uploadPath . '/' . $about->image)) {
            unlink($uploadPath . '/' . $about->image);
        }

        // Hapus data pengguna dari database
        $this->AboutModel->delete($id);

        return redirect()->to(site_url('about-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readAbout()
{
    $about = $this->model->findAll();
    return $this->respond(['status' => true, 'data' => $about]); 
}

}
