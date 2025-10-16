<?php

namespace App\Controllers;

use App\Models\UsersModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Users extends ResourcePresenter
{

    protected $format = 'json';
    protected $modelName = 'App\Models\UsersModel';
    protected $UsersModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->UsersModel = new UsersModel;
    }
    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['users'] = $this->UsersModel->findAll();
        return view ('users/index', $data);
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
        return view('users/new');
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
            $uploadPath = FCPATH . 'image_users';

            // Buat folder jika belum ada
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Generate nama file unik
            $imageName = time() . '_' . $imageFile->getClientName();

            // Pindahkan file ke direktori tujuan
            $imageFile->move($uploadPath, $imageName);

            // Data untuk disimpan ke database
            $usersData = [
                'image' => $imageName, // Gunakan nama file
                'name' => $this->request->getVar('name'),
                'email' => $this->request->getVar('email'),
                'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
                'role' => $this->request->getVar('role'),
            ];

            // Simpan data ke database
            $this->UsersModel->insert($usersData);

            return redirect()->to(site_url('users-tabel'))->with('success', 'Data Berhasil Disimpan');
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
        $users = $this->UsersModel->find($id);

        if (!$users) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        $data['users'] = $users;
        return view('users/edit', $data);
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
        $user = $this->UsersModel->find($id);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_users';
        $imageFile = $this->request->getFile('image');
        $imageName = $user->image; // Gunakan gambar lama jika tidak ada file baru

        // Jika ada file gambar baru yang valid
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            // Hapus file lama jika ada
            if ($user->image && file_exists($uploadPath . '/' . $user->image)) {
                unlink($uploadPath . '/' . $user->image);
            }

            // Generate nama file baru dan pindahkan
            $imageName = time() . '_' . $imageFile->getClientName();
            $imageFile->move($uploadPath, $imageName);
        }

        // Ambil data input dari form, gunakan data lama jika input kosong
        $usersData = [
            'image' => $imageName, // Nama file gambar baru atau lama
            'name' => $this->request->getVar('name') ?? $user->name, // Jika input kosong, gunakan data lama
            'email' => $this->request->getVar('email') ?? $user->email,
            'role' => $this->request->getVar('role') ?? $user->role,
        ];

        // Update data di database
        $this->UsersModel->update($id, $usersData);

        return redirect()->to(site_url('users-tabel'))->with('success', 'Data Berhasil Diperbarui');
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
        $user = $this->UsersModel->find($id);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        $uploadPath = FCPATH . 'image_users';

        // Hapus file gambar jika ada
        if ($user->image && file_exists($uploadPath . '/' . $user->image)) {
            unlink($uploadPath . '/' . $user->image);
        }

        // Hapus data pengguna dari database
        $this->UsersModel->delete($id);

        return redirect()->to(site_url('users-tabel'))->with('success', 'Data Berhasil Dihapus');
    }


    //=============== API ===============//
    public function readUsers()
    {
        $users = $this->UsersModel->findAll();
        return $this->respond(['status' => true, 'data' => $users], 200);
    }

    public function getUsers($user_id)
    {
        $users = $this->UsersModel->find($user_id);

        if ($users) {
            return $this->respond(['status' => true, 'data' => $users], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'User not found'], 404);
        }
    }

    public function insertUsers()
    {
        $rules = [
            'name' => [
                'rules' => 'required'
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email]'
            ],
            'password' => [
                'rules' => 'required|min_length[8]'
            ],
            'confirm_password' => [
                'rules' => 'required|matches[password]'
            ]
        ];

        if ($this->request->getFile('image')) {
            $rules['image'] = [
                'rules' => 'max_size[image,2048]|is_image[image]'
            ];
        }

        if ($this->validate($rules)) {
            $usersModel = new UsersModel;

            $usersData = [
                'name' => $this->request->getVar('name'),
                'email' => $this->request->getVar('email'),
                'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
                'role' => 'mahasiswa'
            ];

            if ($image = $this->request->getFile('image')) {
                if ($image->isValid() && !$image->hasMoved()) {
                    $image->move(ROOTPATH . 'public/image_users');
                    $usersData['image'] = $image->getName();
                }
            } else {
                $usersData['image'] = null;
            }

            $usersModel->save($usersData);

            return $this->respond(['status' => true, 'message' => 'Register Successfully'], 200);
        } else {

            $response = [
                'status' => false,
                'errors' => $this->validator->getErrors(),
            ];

            return $this->respond($response, 422);
        }
    }

    public function updateUsers($user_id)
    {
        $usersModel = new UsersModel;
        $user = $usersModel->find($user_id);

        if (!$user) {
            return $this->respond(['status' => false, 'message' => 'User not found'], 404);
        }

        $rules = [];
        $usersData = [];

        if ($this->request->getVar(index: 'name')) {
            $rules['name'] = 'required';
            $usersData['name'] = $this->request->getVar('name');
        }

        if ($this->request->getVar('email')) {
            $rules['email'] = 'required|valid_email|is_unique[users.email,user_id,{user_id}]';
            $usersData['email'] = $this->request->getVar('email');
        }

        if ($this->request->getVar('password')) {
            $rules['password'] = 'required|min_length[8]';
            $rules['confirm_password'] = 'required|matches[password]';
            $usersData['password'] = password_hash($this->request->getVar('password'), PASSWORD_BCRYPT);
        }

        if ($this->request->getFile('image')) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]';
            if ($image = $this->request->getFile('image')) {
                if ($image->isValid() && !$image->hasMoved()) {
                    $image->move(ROOTPATH . 'public/image_users');
                    $usersData['image'] =  $image->getName();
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

        if (empty($usersData)) {
            return $this->respond(['status' => false, 'message' => 'No data to update'], 422);
        }

        $usersModel->update($user_id, $usersData);

        return $this->respond(['status' => true, 'message' => 'User updated successfully'], 200);
    }


    public function deleteUsers($user_id)
    {
        $usersModel = new UsersModel;
        $users = $usersModel->find($user_id);

        if (!$users) {
            return $this->respond(['status' => false, 'message' => 'User not found'], 404);
        }

        $usersModel->delete($user_id);

        return $this->respond(['status' => true, 'message' => 'User deleted successfully'], 200);
    }

    public function verifyPassword($user_id)
    {

        $usersModel = new UsersModel();
        $user = $usersModel->find($user_id);

        if (!$user) {
            return $this->respond(['status' => false, 'message' => 'User not found'], 404);
        }

        $json = $this->request->getJSON();
        $plainPassword = $json->password;

        if (password_verify($plainPassword, $user['password'])) {
            return $this->respond(['status' => true, 'message' => 'Password is correct'], 200);
        } else {
            return $this->respond(['status' => false, 'message' => 'Invalid password'], 401);
        }
    }
}
