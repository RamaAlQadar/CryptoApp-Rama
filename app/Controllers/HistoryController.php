<?php

namespace App\Controllers;

use App\Models\HistoryModel;

class HistoryController extends BaseController
{
    protected $history;

    public function __construct()
    {
        $this->history = new HistoryModel();
    }

    public function index()
    {
        $data['history'] = $this->history
            ->orderBy('created_at', 'ASC')
            ->findAll();

        return view('history/index', $data);
    }

    public function delete($id)
    {
        // Hapus 2 baris: encrypt dan decrypt berikutnya
        $this->history->where('id', $id)->delete();
        $this->history->where('id', $id + 1)->delete();

        return redirect()->to('/history');
    }

    public function deleteAll()
    {
        $this->history->truncate();
        return redirect()->to('/history');
    }
}















