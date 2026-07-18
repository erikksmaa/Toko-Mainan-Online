<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonial extends BaseController
{
    private TestimonialModel $model;

    public function __construct()
    {
        $this->model = new TestimonialModel();
    }

    public function index()
    {
        $filter = $this->request->getGet('filter') ?? 'all';

        // Apply filter query
        switch ($filter) {
            case 'pending':
                $this->model->where('is_published', 0);
                break;
            case 'published':
                $this->model->where('is_published', 1);
                break;
        }

        $testimonials = $this->model->orderBy('created_at', 'DESC')->paginate(10, 'testimonials');

        $data = [
            'title'          => 'Manajemen Testimoni',
            'filter'         => $filter,
            'testimonials'   => $testimonials,
            'pager'          => $this->model->pager,
            'totalAll'       => (new TestimonialModel())->countAll(),
            'totalPending'   => (new TestimonialModel())->where('is_published', 0)->countAllResults(),
            'totalPublished' => (new TestimonialModel())->where('is_published', 1)->countAllResults(),
        ];

        return view('admin/testimonials/index', $data);
    }

    public function approve(int $id)
    {
        $testi = $this->model->find($id);
        if (! $testi) {
            return redirect()->to('/admin/testimonials')->with('error', 'Testimoni tidak ditemukan.');
        }

        $result = $this->model->approve($id);
        if ($result) {
            return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil dipublish.');
        }

        return redirect()->to('/admin/testimonials')->with('error', 'Gagal mengupdate status testimoni.');
    }

    public function reject(int $id)
    {
        $testi = $this->model->find($id);
        if (! $testi) {
            return redirect()->to('/admin/testimonials')->with('error', 'Testimoni tidak ditemukan.');
        }

        $result = $this->model->reject($id);
        if ($result) {
            return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil disembunyikan.');
        }

        return redirect()->to('/admin/testimonials')->with('error', 'Gagal mengupdate status testimoni.');
    }

    public function delete(int $id)
    {
        $testi = $this->model->find($id);
        if (! $testi) {
            return redirect()->to('/admin/testimonials')->with('error', 'Testimoni tidak ditemukan.');
        }

        $this->model->delete($id);
        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil dihapus.');
    }
}
