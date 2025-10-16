<?php

namespace App\Controllers;

use App\Models\MessageModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Message extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\MessageModel';
    protected $MessageModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->MessageModel = new MessageModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['message'] = $this->MessageModel->findAll();
        return view ('message/index', $data);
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
        //
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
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
        //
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
        //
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
        // Cari data kategori berdasarkan ID
        $message = $this->MessageModel->find($id);

        if (!$message) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pesan tidak ditemukan.');
        }

        // Hapus data di database
        $this->MessageModel->delete($id);

        return redirect()->to(site_url('message-tabel'))->with('success', 'Pesan berhasil dihapus.');
    }

    //=============== API ===============//
    public function readMessage()
    {
        $message = $this->MessageModel->findAll();
        return $this->respond(['status' => true, 'data' => $message], 200);
    }

    public function getMessage($message_id)
    {
        $message = $this->MessageModel->find($message_id);

        if ($message) {
            return $this->respond(['status' => true, 'data' => $message], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'Contact not found'], 404);
        }
    }

    public function insertMessage()
{
    $data = $this->request->getJSON(true); // Ambil JSON payload

    // Aturan validasi
    $rules = [
        'name'             => 'required',
        'email'            => 'required|valid_email',
        'nama_perusahaan'  => 'required',
        'jenis_industri'   => 'required',
        'alamat_perusahaan'=> 'required',
        'no_telepon'       => 'required|numeric',
        'info'             => 'required',
        'message_content'  => 'required',
    ];

    if ($this->validate($rules)) {
        $messageModel = new MessageModel();
        $messageModel->insert($data);

        return $this->respond(['status' => true, 'message' => 'Message added successfully'], 200);
    } else {
        return $this->respond(['status' => false, 'errors' => $this->validator->getErrors()], 422);
    }
}



    public function deleteMessage($message_id)
    {
        $messageModel = new MessageModel;
        $message = $messageModel->find($message_id);

        if (!$message) {
            return $this->respond(['status' => false, 'message' => 'Message not found'], 404);
        }

        $messageModel->delete($message_id);

        return $this->respond(['status' => true, 'message' => 'Message deleted successfully'], 200);
    }
}
