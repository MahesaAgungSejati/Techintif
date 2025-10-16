<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class News extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\NewsModel';
    protected $NewsModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->NewsModel = new NewsModel;
    }

    public function index()
    {
        $data['news'] = $this->NewsModel->findAll();
        return view ('news/index', $data);
    }

    public function show($id = null) // Perhatikan penambahan = null
    {
        $newsModel = new NewsModel();
        $news = $newsModel->find($id);

        if (!$news) {
            return $this->failNotFound('News not found');
        }

        return $this->respond($news);
    }

    public function new()
    {
        return view('news/new');
    }

    public function create()
{
    $imageFile = $this->request->getFile('image'); // Variabel asli untuk file

    if ($imageFile !== null && $imageFile->isValid() && !$imageFile->hasMoved()) {
        $uploadPath = FCPATH . 'image_news';

        // Buat folder jika belum ada
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Generate nama file unik
        $imageName = time() . '_' . $imageFile->getClientName();

        // Pindahkan file ke direktori tujuan
        $imageFile->move($uploadPath, $imageName);

        // Periksa apakah data content berhasil diterima
        $content = $this->request->getVar('content');
        log_message('debug', 'Content: ' . print_r($content, true));  // Cek apakah konten diterima
        $content = htmlspecialchars_decode($content);

        // Data untuk disimpan ke database
        $newsData = [
            'image' => $imageName, // Gunakan nama file
            'title' => $this->request->getVar('title'),
            'description' => $this->request->getVar('description'),
            'content' => $content
        ];

        // Simpan data ke database
        $this->NewsModel->insert($newsData);

        return redirect()->to(site_url('news-tabel'))->with('success', 'Data Berhasil Disimpan');
    } else {
        return redirect()->back()->withInput()->with('error', 'Failed to upload image.');
    }
}

    public function edit($id = null)
    {
        $news = $this->NewsModel->find($id);

        if (!$news) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("News dengan ID $id tidak ditemukan.");
        }

        $data['news'] = $news;
        return view('news/edit', $data);
    }

    public function update($id = null)
    {
        $news = $this->NewsModel->find($id);

        if (!$news) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("News dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_news';
        $imageFile = $this->request->getFile('image');
        $imageName = $news->image; // Gunakan gambar lama jika tidak ada file baru

        // Jika ada file gambar baru yang valid
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            // Hapus file lama jika ada
            if ($news->image && file_exists($uploadPath . '/' . $news->image)) {
                unlink($uploadPath . '/' . $news->image);
            }

            // Generate nama file baru dan pindahkan
            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $newsData = [
            'image' => $imageName, // Nama file gambar baru atau lama
            'title' => $this->request->getVar('title') ?? $news->title, // Jika input kosong, gunakan data lama
            'description' => $this->request->getVar('description') ?? $news->description,
            'content' => $this->request->getVar('content') ?? $news->content
        ];

        // Update data di database
        $this->NewsModel->update($id, $newsData);

        return redirect()->to(site_url('news-tabel'))->with('success', 'Data Berhasil Diperbarui');
    }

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
        $news = $this->NewsModel->find($id);

        if (!$news) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("News dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_news';

        // Hapus file gambar jika ada
        if ($news->image && file_exists($uploadPath . '/' . $news->image)) {
            unlink($uploadPath . '/' . $news->image);
        }

        // Hapus data pengguna dari database
        $this->NewsModel->delete($id);

        return redirect()->to(site_url('news-tabel'))->with('success', 'Data Berhasil Dihapus');
    }

    //=============== API ===============//
    public function readNews()
    {
        $news = $this->NewsModel->findAll();
        return $this->respond(['status' => true, 'data' => $news], 200);
    }

    public function getNews($news_id)
    {
        $news = $this->NewsModel->find($news_id);

        if ($news) {
            return $this->respond(['status' => true, 'data' => $news], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'News not found'], 404);
        }
    }

  public function insertNews()
{
    $rules = [
        'title' => [
            'rules' => 'required'
        ],
        'description' => [
            'rules' => 'required'
        ],
        'content' => [
            'rules' => 'required'
        ],
    ];

    // Validasi gambar hanya jika diunggah
    if ($this->request->getFile('image')->isValid()) {
        $rules['image'] = [
            'rules' => 'max_size[image,5048]|is_image[image]|mime_in[image,image/png,image/jpg,image/jpeg]'
        ];
    }

    if (!$this->validate($rules)) {
        return $this->respond([
            'status' => false,
            'errors' => $this->validator->getErrors(),
        ], 422);
    }

    $newsModel = new NewsModel();

    $newsData = [
        'title' => $this->request->getVar('title'),
        'description' => $this->request->getVar('description'),
        'content' => $this->request->getVar('content'), // Pastikan ini diisi dari CKEditor
    ];

    // Proses upload gambar jika ada
    $image = $this->request->getFile('image');
    if ($image->isValid() && !$image->hasMoved()) {
        // $imageName = time() . '_' . $image->getClientName();
        $imageName = time() . '_' . str_replace(' ', '_', $image->getClientName());
        $image->move(FCPATH . 'image_news', $imageName); // Gunakan FCPATH agar konsisten
        $newsData['image'] = $imageName;
    }

    $newsModel->insert($newsData);

    return $this->respond([
        'status' => true,
        'message' => 'Added News Successfully'
    ], 200);
}


    public function updateNews($news_id)
    {
        $newsModel = new NewsModel;
        $news = $newsModel->find($news_id);

        if (!$news) {
            return $this->respond(['status' => false, 'message' => 'News not found'], 404);
        }

        $rules = [];
        $newsData = [];

        if ($this->request->getVar(index: 'title')) {
            $rules['title'] = 'required';
            $newsData['title'] = $this->request->getVar('title');
        }

        if ($this->request->getVar(index: 'description')) {
            $rules['description'] = 'required';
            $newsData['description'] = $this->request->getVar('description');
        }

        if ($this->request->getVar(index: 'content')) {
            $rules['content'] = 'required';
            $newsData['content'] = $this->request->getVar('content');
        }

        if ($this->request->getFile('image')) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]';
            if ($image = $this->request->getFile('image')) {
                if ($image->isValid() && !$image->hasMoved()) {
                    $image->move(ROOTPATH . 'public/image_news');
                    $newsData['image'] =  $image->getName();
                }
            }
        }

        if (!empty($rules)) {
            if (!$this->validate($rules)) {
                $response = [
                    'status' => false,
                    'errors' => $this->validator->getErrors(),
                ];
                return $this->respond($response, 422);
            }
        }

        if (empty($newsData)) {
            return $this->respond(['status' => false, 'message' => 'No data to update'], 422);
        }

        $newsModel->update($news_id, $newsData);

        return $this->respond(['status' => true, 'message' => 'News updated successfully'], 200);
    }

    public function deleteNews($news_id)
    {
        $newsModel = new NewsModel;
        $news = $newsModel->find($news_id);

        if (!$news) {
            return $this->respond(['status' => false, 'message' => 'News not found'], 404);
        }

        $newsModel->delete($news_id);

        return $this->respond(['status' => true, 'message' => 'News deleted successfully'], 200);
    }
}
