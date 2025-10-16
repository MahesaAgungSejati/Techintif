<?php

namespace App\Controllers;

use App\Models\ProjectsModel;
use App\Models\CategoriesModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Projects extends ResourcePresenter
{
    protected $format = 'json';
    protected $modelName = 'App\Models\ProjectsModel';
    protected $ProjectsModel;
    protected $CategoriesModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->ProjectsModel = new ProjectsModel;
        $this->CategoriesModel = New CategoriesModel();
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['projects'] = $this->ProjectsModel->getProjectsWithCategories();
        return view('projects/index', $data);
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
        $data['categories'] = $this->CategoriesModel->findAll();
        return view('projects/new', $data);
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $imageFile = $this->request->getFile('image'); // File gambar yang diunggah

        if ($imageFile !== null && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $uploadPath = FCPATH . 'image_projects';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $projectsData = [
                'category_id'  => $this->request->getVar('category_id'),
                'title'        => $this->request->getVar('title'),
                'description'  => $this->request->getVar('description'),
                'image'        => $imageName, // Gunakan nama file gambar
                'link'         => $this->request->getVar('link'),
            ];

            // Simpan data ke database
            $this->ProjectsModel->insert($projectsData);

            return redirect()->to(site_url('projects-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $projects = $this->ProjectsModel->find($id);
        if(is_object($projects)) {
            $data['projects'] = $projects;
            $data['categories'] = $this->CategoriesModel->findAll();
            return view('projects/edit', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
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
        $project = $this->ProjectsModel->find($id);

        if (!$project) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $imageFile = $this->request->getFile('image');
        $imageName = $project->image; // Default gambar lama

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $uploadPath = FCPATH . 'image_projects';

            // Hapus gambar lama jika ada
            if ($project->image && file_exists($uploadPath . '/' . $project->image)) {
                unlink($uploadPath . '/' . $project->image);
            }

            // Generate nama file baru
            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Data yang akan diperbarui
        $updateData = [
            'category_id'  => $this->request->getVar('category_id') ?? $project->category_id,
            'title'        => $this->request->getVar('title') ?? $project->title,
            'description'  => $this->request->getVar('description') ?? $project->description,
            'image'        => $imageName,
            'link'         => $this->request->getVar('link') ?? $project->link,
        ];

        $this->ProjectsModel->update($id, $updateData);

        return redirect()->to(site_url('projects-tabel'))->with('success', 'Data berhasil diperbarui.');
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
        $project = $this->ProjectsModel->find($id);

        if (!$project) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $uploadPath = FCPATH . 'image_projects';

        // Hapus gambar jika ada
        if ($project->image && file_exists($uploadPath . '/' . $project->image)) {
            unlink($uploadPath . '/' . $project->image);
        }

        // Hapus data dari database
        $this->ProjectsModel->delete($id);

        return redirect()->to(site_url('projects-tabel'))->with('success', 'Data berhasil dihapus.');
    }


    //=============== API ===============//
    public function readProjects()
    {
         $projects = $this->model->findAll(); // Mengambil semua data dari tabel 'projects'
        return $this->respond($projects);
    }

//     public function getbyCategories()
// {
//     $model = new ProjectsModel();
//     $data['projects'] = $model->getProjectsWithCategory();
//     return $this->response->setJSON($data);
// }

public function getWithout7()
    {
        $projectModel = new ProjectsModel();

        // Ambil semua data proyek kecuali yang memiliki category_id = 7
        $projects = $projectModel->where('category_id !=', 7)
                                 ->orderBy('project_id', 'DESC') // Urutkan dari terbesar ke terkecil
                                 ->findAll();

        return $this->respond($projects, 200);
    }


    public function getProjects($project_id)
    {
        $projects = $this->ProjectsModel->find($project_id);

        if ($projects) {
            return $this->respond(['status' => true, 'data' => $projects], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'Project not found'], 404);
        }
    }

    public function getProjectsByCategory($id = null)
    {
        $projectModel = new ProjectsModel();

        if ($id === null || $id == 0) {
            $projects = $projectModel->orderBy('project_id', 'DESC')->findAll();
        } else {
            $projects = $projectModel
                ->where('category_id', $id)
                ->orderBy('project_id', 'DESC')
                ->findAll();
        }

        return $this->respond([
            'status' => true,
            'message' => 'Projects retrieved successfully',
            'data' => $projects,
        ]);
    }


    public function insertProjects()
    {
        $rules = [
            'category_id' => [
                'rules' => 'required'
            ],
            'title' => [
                'rules' => 'required'
            ],
            'description' => [
                'rules' => 'required'
            ],
            'link' => [
                'rules' => 'required'
            ],
        ];

        if ($this->request->getFile('logo')) {
            $rules['logo'] = [
                'rules' => 'max_size[logo,2048]|is_image[logo]'
            ];
        }

        if ($this->request->getFile('image')) {
            $rules['image'] = [
                'rules' => 'max_size[image,2048]|is_image[image]'
            ];
        }

        if ($this->validate($rules)) {
            $projectsModel = new ProjectsModel;

            $projectsData = [
                'category_id' => $this->request->getVar('category_id'),
                'title' => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
                'link' => $this->request->getVar('link'),
            ];

            if ($logo = $this->request->getFile('logo')) {
                if ($logo->isValid() && !$logo->hasMoved()) {
                    $logo->move(ROOTPATH . 'public/image_projects'); 
                    $projectsData['logo'] = $logo->getName(); 
                } else {
                    $projectsData['logo'] = null; 
                }
            }

            if ($image = $this->request->getFile('image')) {
                if ($image->isValid() && !$image->hasMoved()) {
                    $image->move(ROOTPATH . 'public/image_projects'); 
                    $projectsData['image'] = $image->getName();
                } else {
                    $projectsData['image'] = null;
                }
            } else {
                $projectsData['image'] = null;
            }

            $projectsModel->save($projectsData);

            return $this->respond(['status' => true, 'message' => 'Added Projects Successfully'], 200);
        } else {
            $response = [
                'status' => false,
                'errors' => $this->validator->getErrors(),
            ];

            return $this->respond($response, 422);
        }
    }

    public function updateProjects ($project_id)
    {
        $projectsModel = new ProjectsModel;
        $projects = $projectsModel->find($project_id);

        if (!$projects) {
            return $this->respond(['status' => false, 'message' => 'Projects not found'], 404);
        }

        $rules = [];
        $projectsData = [];

        if ($this->request->getVar(index: 'category_id')) {
            $rules['category_id'] = 'required';
            $projectsData['category_id'] = $this->request->getVar('category_id');
        }

        if ($this->request->getVar(index: 'title')) {
            $rules['title'] = 'required';
            $projectsData['title'] = $this->request->getVar('title');
        }

        if ($this->request->getVar(index: 'description')) {
            $rules['description'] = 'required';
            $projectsData['description'] = $this->request->getVar('description');
        }

        if ($this->request->getVar(index: 'link')) {
            $rules['link'] = 'required';
            $projectsData['link'] = $this->request->getVar('link');
        }

        if ($this->request->getFile('logo')) {
            $rules['logo'] = 'max_size[logo,2048]|is_image[logo]';
            if ($logo = $this->request->getFile('logo')) {
                if ($logo->isValid() && !$logo->hasMoved()) {
                    $logo->move(ROOTPATH . 'public/image_projects');
                    $projectsData['logo'] =  $logo->getName();
                }
            }
        }

        if ($this->request->getFile('image')) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]';
            if ($image = $this->request->getFile('image')) {
                if ($image->isValid() && !$image->hasMoved()) {
                    $image->move(ROOTPATH . 'public/image_projects');
                    $projectsData['image'] =  $image->getName();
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

        if (empty($projectsData)) {
            return $this->respond(['status' => false, 'message' => 'No data to update'], 422);
        }

        $projectsModel->update($project_id, $projectsData);

        return $this->respond(['status' => true, 'message' => 'Project updated successfully'], 200);
    }

    public function deleteProjects($project_id)
    {
        $projectsModel = new ProjectsModel;
        $projects = $projectsModel->find($project_id);

        if (!$projects) {
            return $this->respond(['status' => false, 'message' => 'Projects not found'], 404);
        }

        $projectsModel->delete($project_id);

        return $this->respond(['status' => true, 'message' => 'Projects deleted successfully'], 200);
    }
    
}
