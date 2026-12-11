<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class News extends BaseController
{
    public function index()
    {
        $model = new ArticleModel();

        $data['articles'] = $model
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('news/home', $data);
    }

    public function article($id)
    {
        $model = new ArticleModel();

        $data['article'] = $model->find($id);

        if (!$data['article']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/article', $data);
    }

    public function category()
    {
        $model = new CategoryModel();

        $data['categories'] = $model
            ->orderBy('category_name', 'ASC')
            ->findAll();

        return view('news/category', $data);
    }

    public function search()
    {
        $model = new ArticleModel();

        $search = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category_id');

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('content', $search)
                ->groupEnd();
        }

        if ($categoryId > 0) {
            $model->where('category_id', $categoryId);
        }

        $data['articles'] = $model
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['search'] = $search;
        $data['categoryId'] = $categoryId;

        return view('news/search', $data);
    }
}