<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Admin extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Access denied');
        }

        $model = new ArticleModel();

        $data['articles'] = $model
            ->select('articles.*, categories.category_name')
            ->join(
                'categories',
                'categories.category_id = articles.category_id',
                'left'
            )
            ->orderBy('articles.created_at', 'DESC')
            ->findAll();

        return view('admin/index', $data);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Access denied');
        }

        $articleModel = new ArticleModel();
        $categoryModel = new CategoryModel();

        $data['categories'] = $categoryModel->findAll();
        $data['message'] = '';

        if ($this->request->is('post')) {

            $title = trim($this->request->getPost('title') ?? '');
            $content = trim($this->request->getPost('content') ?? '');
            $category_id = (int)$this->request->getPost('category_id');

            if ($title === '' || $content === '' ||
                !$categoryModel->find($category_id)) {

                $data['message'] = 'Please fill in all fields correctly.';

            } else {

                $saved = $articleModel->insert([
                    'title' => $title,
                    'content' => $content,
                    'category_id' => $category_id
                ]);

                if ($saved !== false) {
                    return redirect()->to(site_url('admin'));
                }

                $data['message'] = 'Could not add article.';
            }
        }

        return view('admin/add', $data);
    }

    public function edit($id)
    {
        if (session()->get('role') !== 'admin') {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Access denied');
        }

        $articleModel = new ArticleModel();
        $categoryModel = new CategoryModel();

        $article = $articleModel->find($id);

        if (!$article) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Article not found');
        }

        $data['article'] = $article;
        $data['categories'] = $categoryModel->findAll();
        $data['message'] = '';

        if ($this->request->is('post')) {

            $title = trim($this->request->getPost('title') ?? '');
            $content = trim($this->request->getPost('content') ?? '');
            $category_id = (int)$this->request->getPost('category_id');

            if ($title === '' || $content === '' ||
                !$categoryModel->find($category_id)) {

                $data['message'] = 'Please fill in all fields correctly.';

            } else {

                $updated = $articleModel->update($id, [
                    'title' => $title,
                    'content' => $content,
                    'category_id' => $category_id
                ]);

                if ($updated) {
                    return redirect()->to(site_url('admin'));
                }

                $data['message'] = 'Could not update article.';
            }
        }

        return view('admin/edit', $data);
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Access denied');
        }

        if (!$this->request->is('post')) {
            return $this->response
                ->setStatusCode(405)
                ->setBody('Method not allowed');
        }

        $model = new ArticleModel();

        if (!$model->find($id)) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Article not found');
        }

        if (!$model->delete($id)) {
            return $this->response
                ->setStatusCode(500)
                ->setBody('Could not delete article');
        }

        return redirect()->to(site_url('admin'));
    }

}
