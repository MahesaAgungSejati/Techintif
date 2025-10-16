<?php

namespace App\Controllers;

use App\Models\CategoriesModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Categories extends ResourcePresenter
{

    use ResponseTrait;
    protected $format = 'json';
    protected $CategoriesModel;

    public function __construct()
    {
        $this->CategoriesModel = new CategoriesModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['categories'] = $this->CategoriesModel->findAll();
        return view ('categories/index', $data);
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
        return view ('categories/new');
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
            'name' => 'required|min_length[3]|max_length[255]'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Simpan data ke database
        $this->CategoriesModel->save([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('categories-tabel'))->with('success', 'Kategori berhasil dibuat.');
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
        $categories = $this->CategoriesModel->find($id);

        if (!$categories) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan.');
        }

        // Kirim data ke view
        $data['categories'] = $categories;
        return view('categories/edit', $data);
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
            'name' => 'required|min_length[3]|max_length[255]'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Cari data kategori berdasarkan ID
        $category = $this->CategoriesModel->find($id);

        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan.');
        }

        // Update data di database
        $this->CategoriesModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('categories-tabel'))->with('success', 'Kategori berhasil diperbarui.');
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
        $category = $this->CategoriesModel->find($id);

        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan.');
        }

        // Hapus data di database
        $this->CategoriesModel->delete($id);

        return redirect()->to(site_url('categories-tabel'))->with('success', 'Kategori berhasil dihapus.');
    }



    //=============== API ===============//
    public function readCategories()
    {
        $categories = $this->CategoriesModel->findAll();
        return $this->respond(['status' => true, 'data' => $categories], 200);
    }

    public function getCategories($category_id)
    {
        $categories = $this->CategoriesModel->find($category_id);

        if ($categories) {
            return $this->respond(['status' => true, 'data' => $categories], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'Categories not found'], 404);
        }
    }

    public function insertCategories()
    {
        $rules = [
            'name' => 'required'
        ];

        if ($this->validate($rules)) {
            $categoriesModel = new CategoriesModel;

            $categoriesData = [
                'name' => $this->request->getVar('name')
            ];
            $categoriesModel->save($categoriesData);

            return $this->respond(['status' => true, 'message' => 'Category successfully added'], 200);
        } else {
            $response = [
                'status' => false,
                'errors' => $this->validator->getErrors(),
            ];

            return $this->respond($response, 422);
        }
    }


    public function updateCategories($category_id)
    {
        $categoriesModel = new CategoriesModel;
        $categories = $categoriesModel->find($category_id);

        if (!$categories) {
            return $this->respond(['status' => false, 'message' => 'Categories not found'], 404);
        }

        $rules = [];
        $categoriesData = [];

        if ($this->request->getVar(index: 'name')) {
            $rules['name'] = 'required';
            $categoriesData['name'] = $this->request->getVar('name');

            if (!empty($rules)) {
                if (!$this->validate($rules)) {
                    $response = [
                        'status' => false,
                        'errors' => $this->validator->getErrors(),
                    ];
                    return $this->respond($response, 422);
                }
            }

            if (empty($categoriesData)) {
                return $this->respond(['status' => false, 'message' => 'No data to update'], 422);
            }

            $categoriesModel->update($category_id, $categoriesData);

            return $this->respond(['status' => true, 'message' => 'Categories updated successfully'], 200);
        }
    }

    public function deleteCategories($category_id)
    {
        $categoriesModel = new CategoriesModel;
        $categpries = $categoriesModel->find($category_id);

        if (!$categpries) {
            return $this->respond(['status' => false, 'message' => 'Categories not found'], 404);
        }

        $categoriesModel->delete($category_id);

        return $this->respond(['status' => true, 'message' => 'Categories deleted successfully'], 200);
    }

}
