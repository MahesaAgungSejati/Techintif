<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use App\Models\ServiceModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Service extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\ServiceModel';
    protected $ServiceModel;
 
    use ResponseTrait;

    public function __construct()
    {
        $this->ServiceModel = new ServiceModel();
    }

    // Function untuk menampilkan semua data layanan
    public function index()
    {
        $data['service'] = $this->ServiceModel->findAll();
        return view('service/index', $data);
    }

    // Function untuk menampilkan form tambah layanan
    public function new()
    {
        return view('service/new');
    }

    // Function untuk menyimpan data layanan ke database
    public function create()
    {
        $validation = $this->validate([
            'title'   => 'required|min_length[3]',
            'content' => 'required',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->ServiceModel->save([
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'), // CKEditor content
        ]);

        return redirect()->to('service-tabel')->with('success', 'Layanan berhasil ditambahkan!');
    }

     // Function untuk menampilkan form edit layanan
     public function edit($id = null)
     {
         $data['service'] = $this->ServiceModel->find($id);
         if (!$data['service']) {
             return redirect()->to('service-tabel')->with('error', 'Layanan tidak ditemukan!');
         }
         return view('service/edit', $data);
     }
 
     // Function untuk memperbarui data layanan
     public function update($id = null)
     {
         $validation = $this->validate([
             'title'   => 'required|min_length[3]',
             'content' => 'required',
         ]);
 
         if (!$validation) {
             return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
         }
 
         $this->ServiceModel->update($id, [
             'title'   => $this->request->getPost('title'),
             'content' => $this->request->getPost('content'), // CKEditor content
         ]);
 
         return redirect()->to('service-tabel')->with('success', 'Layanan berhasil diperbarui!');
     }

    // Function untuk menghapus data layanan
     public function delete($id = null)
        {
            $service = $this->ServiceModel->find($id);
            if (!$service) {
                return redirect()->to('service-tabel')->with('error', 'Layanan tidak ditemukan!');
            }

            $this->ServiceModel->delete($id);
            return redirect()->to('service-tabel')->with('success', 'Layanan berhasil dihapus!');
     }

    //=============== API ===============//

    public function readService()
    {
        $services = $this->ServiceModel->findAll();
    
        if (!$services) {
            return $this->respond(['status' => false, 'message' => 'No services found'], 404);
        }
    
        // Decode HTML entities agar tampil sesuai di frontend
        foreach ($services as $service) {
            $service->content = htmlspecialchars_decode($service->content);
        }
    
        return $this->respond(['status' => true, 'data' => $services], 200);
    }
    

    // public function getService($service_id)
    // {
    //     $service = $this->ServiceModel->find($service_id);

    //     if ($service) {
    //         return $this->respond(['status' => true, 'data' => $service], 200);
    //     } else {
    //         return $this->respond(['status' => false, 'message' => 'Service not found'], 404);
    //     }
    // }

    public function show($id = null) // Perhatikan penambahan = null
    {
        $serviceModel = new ServiceModel();
        $service = $serviceModel->find($id);

        if (!$service) {
            return $this->failNotFound('Service not found');
        }

        return $this->respond($service);
    }
}
