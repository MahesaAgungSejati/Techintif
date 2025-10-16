<?php

namespace App\Controllers;

use App\Models\ChatbotModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourcePresenter;

class Chatbot extends ResourcePresenter
{

    use ResponseTrait;
    protected $format = 'json';
    protected $ChatbotModel;

    public function __construct()
    {
        $this->ChatbotModel = new ChatbotModel;
    }

    /**
     * Present a view of resource objects.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['chatbot'] = $this->ChatbotModel->findall();
        return view ('chatbot/index', $data);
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
        return view ('chatbot/new');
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
             'keyword' => 'required|min_length[3]|max_length[255]',
             'answer' => 'required|min_length[3]|max_length[255]'
         ]);
 
         if (!$this->validate($validation->getRules())) {
             return redirect()->back()->withInput()->with('errors', $validation->getErrors());
         }
 
         // Simpan data ke database
         $this->ChatbotModel->save([
             'keyword' => $this->request->getPost('keyword'),
             'answer' => $this->request->getPost('answer')
         ]);
 
         return redirect()->to(site_url('chatbot-tabel'))->with('success', 'Keyword berhasil dibuat.');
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
        {
            $chatbot = $this->ChatbotModel->find($id);
    
            if (!$chatbot) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Keyword tidak ditemukan.');
            }
    
            // Kirim data ke view
            $data['chatbot'] = $chatbot;
            return view('chatbot/edit', $data);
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
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'keyword' => 'required|min_length[3]|max_length[255]',
            'answer' => 'required|min_length[3]|max_length[255]'
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $chatbot = $this->ChatbotModel->find($id);

        if (!$chatbot) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Keyword tidak ditemukan.');
        }

        $this->ChatbotModel->update($id, [
            'keyword' => $this->request->getPost('keyword'),
            'answer' => $this->request->getPost('answer')
        ]);

        return redirect()->to(site_url('chatbot-tabel'))->with('success', 'Keyword berhasil diperbarui.');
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
        $chatbot = $this->ChatbotModel->find($id);

        if (!$chatbot) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Keyword tidak ditemukan.');
        }

        // Hapus data di database
        $this->ChatbotModel->delete($id);

        return redirect()->to(site_url('chatbot-tabel'))->with('success', 'Keyword berhasil dihapus.');
    }


    // ----------------- API ----------------//

    public function ask()
    {
        $contentType = $this->request->getHeaderLine('Content-Type');
        
        // Ambil input berdasarkan jenis content type
        if (strpos($contentType, 'application/json') !== false) {
            $json = $this->request->getJSON();
            $sentence = $json->keyword ?? null;
        } else {
            $sentence = $this->request->getPost('keyword');
        }

        if (!$sentence) {
            return $this->failValidationErrors('Keyword is required!');
        }

        // Ambil semua keyword dari database
        $keywords = $this->ChatbotModel->getAllKeywords();

        // Array untuk menyimpan jawaban dari keyword yang cocok
        $matchedAnswers = [];

        foreach ($keywords as $keyword) {
            if (stripos($sentence, $keyword->keyword) !== false) { // stripos untuk case-insensitive
                // Cari jawaban untuk keyword yang cocok
                $answer = $this->ChatbotModel->getAnswerByKeyword($keyword->keyword);
                if ($answer) {
                    $matchedAnswers[] = $answer->answer;
                }
            }
        }

        if (!empty($matchedAnswers)) {
            // Jika menggunakan JSON, kembalikan semua jawaban sebagai array
            if (strpos($contentType, 'application/json') !== false) {
                return $this->respond([
                    'status' => true,
                    'answers' => $matchedAnswers
                ], 200);
            }

            // Jika tidak, gabungkan jawaban sebagai string untuk form-data
            $response = implode('<br>', $matchedAnswers);
            return $this->respond([
                'status' => true,
                'answer' => $response
            ], 200);
        } else {
            // Jika tidak ada keyword yang cocok
            return $this->failNotFound('Keyword not found!');
        }
    }


    // ------------ Testing --------------- //

    public function chatbotTest()
    {
        return view('chatbot/test');
    }

    public function askNonAPI()
    {
        $sentence = $this->request->getPost('keyword'); // Ambil input dari form

        if (!$sentence) {
            return view('chatbot/test', [
                'error' => 'Keyword is required!',
                'response' => null,
            ]);
        }

        // Ambil semua keyword dari database
        $keywords = $this->ChatbotModel->getAllKeywords();

        // Array untuk menyimpan jawaban dari keyword yang cocok
        $matchedAnswers = [];

        foreach ($keywords as $keyword) {
            if (stripos($sentence, $keyword->keyword) !== false) { // stripos untuk case-insensitive
                // Cari jawaban untuk keyword yang cocok
                $answer = $this->ChatbotModel->getAnswerByKeyword($keyword->keyword);
                if ($answer) {
                    $matchedAnswers[] = $answer->answer;
                }
            }
        }

        if (!empty($matchedAnswers)) {
            // Gabungkan semua jawaban yang cocok
            $response = implode('<br>', $matchedAnswers);

            return view('chatbot/test', [
                'response' => $response,
                'error' => null,
            ]);
        } else {
            // Jika tidak ada keyword yang cocok
            return view('chatbot/test', [
                'error' => 'Keyword not found!',
                'response' => null,
            ]);
        }
    }

    
}
