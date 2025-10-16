<?php

namespace App\Controllers;

use App\Models\PricingModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Pricing extends ResourcePresenter
{

    use ResponseTrait;
    protected $format = 'json';
    protected $PricingModel;

    public function __construct()
    {
        $this->PricingModel = new PricingModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['pricing'] = $this->PricingModel->findAll();
        return view ('pricing/index', $data);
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
        return view ('pricing/new');
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[255]',
            'price' => 'required|min_length[3]|max_length[255]',
            'feature_1' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_2' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_3' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_4' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_5' => 'permit_empty|min_length[3]|max_length[255]',
        ]);
    
        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
    
        // Simpan data ke database
        $this->PricingModel->save([
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'feature_1' => $this->request->getPost('feature_1'),
            'feature_2' => $this->request->getPost('feature_2'),
            'feature_3' => $this->request->getPost('feature_3'),
            'feature_4' => $this->request->getPost('feature_4'),
            'feature_5' => $this->request->getPost('feature_5'),
        ]);
    
        return redirect()->to(site_url('pricing-tabel'))->with('success', 'Pricing berhasil dibuat.');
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
        // Cari data kategori berdasarkan ID
        $pricing = $this->PricingModel->find($id);

        if (!$pricing) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pricing tidak ditemukan.');
        }

        // Kirim data ke view
        $data['pricing'] = $pricing;
        return view('pricing/edit', $data);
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
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[255]',
            'price' => 'required|min_length[3]|max_length[255]',
            'feature_1' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_2' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_3' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_4' => 'permit_empty|min_length[3]|max_length[255]',
            'feature_5' => 'permit_empty|min_length[3]|max_length[255]',
        ]);
    
        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
    
        // Cari data pricing berdasarkan ID
        $pricing = $this->PricingModel->find($id);
    
        if (!$pricing) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pricing tidak ditemukan.');
        }
    
        // Update data di database
        $this->PricingModel->update($id, [
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'feature_1' => $this->request->getPost('feature_1'),
            'feature_2' => $this->request->getPost('feature_2'),
            'feature_3' => $this->request->getPost('feature_3'),
            'feature_4' => $this->request->getPost('feature_4'),
            'feature_5' => $this->request->getPost('feature_5'),
        ]);
    
        return redirect()->to(site_url('pricing-tabel'))->with('success', 'Pricing berhasil diperbarui.');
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
        $pricing = $this->PricingModel->find($id);

        if (!$pricing) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pricing tidak ditemukan.');
        }

        // Hapus data di database
        $this->PricingModel->delete($id);

        return redirect()->to(site_url('pricing-tabel'))->with('success', 'Pricing berhasil dihapus.');
    }

    //=============== API ===============//
    public function readPricing()
    {
        $pricing = $this->PricingModel->findAll(); // Mengambil semua data dari tabel 'projects'
        return $this->respond($pricing);
    }
}
