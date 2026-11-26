<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Career;

final class CareerController
{
    public function index(): void
    {
        View::render('admin/career/list', [
            'title'      => 'Career',
            'activeMenu' => 'career',
            'success'    => flash('success'),
            'error'      => flash('error'),
        ]);
    }

    public function data(): void
    {
        json_response(['data' => Career::allOrdered()]);
    }

    public function create(): void
    {
        View::render('admin/career/add', [
            'title'      => 'Add Career',
            'activeMenu' => 'career',
            'error'      => flash('error'),
            'old'        => [
                'title'          => flash('old_title'),
                'experience'     => flash('old_experience'),
                'no_of_openings' => flash('old_no_of_openings') ?? '1',
                'location'       => flash('old_location'),
                'description'    => flash('old_description'),
                'skill'          => flash('old_skill'),
                'status'         => flash('old_status') ?? '1',
            ],
        ]);
    }

    public function store(): void
    {
        [$data, $error] = $this->input();

        if ($error !== null) {
            $this->flashOld($data, $error);
            redirect('/admin/career/add');
        }

        Career::create($data);
        flash('success', 'Career added successfully');
        redirect('/admin/career');
    }

    public function edit(string $id): void
    {
        $career = Career::find((int) $id);
        if ($career === null) {
            flash('error', 'Career not found');
            redirect('/admin/career');
        }

        View::render('admin/career/edit', [
            'title'      => 'Edit Career',
            'activeMenu' => 'career',
            'error'      => flash('error'),
            'career'     => $career,
        ]);
    }

    public function update(string $id): void
    {
        $id     = (int) $id;
        $career = Career::find($id);
        if ($career === null) {
            flash('error', 'Career not found');
            redirect('/admin/career');
        }

        [$data, $error] = $this->input();

        if ($error !== null) {
            flash('error', $error);
            redirect('/admin/career/edit/' . $id);
        }

        Career::update($id, $data);
        flash('success', 'Career updated successfully');
        redirect('/admin/career');
    }

    public function updateStatus(): void
    {
        $id     = (int) ($_POST['id'] ?? 0);
        $status = ($_POST['status'] ?? '') === '1' ? 1 : 0;

        if (Career::find($id) === null) {
            json_response(['success' => false, 'message' => 'Not found'], 404);
        }

        Career::update($id, ['status' => $status]);
        json_response(['success' => true]);
    }

    public function destroy(string $id): void
    {
        $id = (int) $id;

        if (Career::find($id) === null) {
            json_response(['success' => false, 'message' => 'Career not found'], 404);
        }

        Career::delete($id);
        json_response(['success' => true]);
    }

    /** @return array{0:array<string,mixed>,1:?string} */
    private function input(): array
    {
        $data = [
            'title'          => trim((string) ($_POST['title'] ?? '')),
            'experience'     => trim((string) ($_POST['experience'] ?? '')),
            'no_of_openings' => (int) ($_POST['no_of_openings'] ?? 0),
            'location'       => trim((string) ($_POST['location'] ?? '')),
            'description'    => trim((string) ($_POST['description'] ?? '')),
            'skill'          => trim((string) ($_POST['skill'] ?? '')),
            'status'         => ($_POST['status'] ?? '1') === '0' ? 0 : 1,
        ];

        $error = null;

        if ($data['title'] === '') {
            $error = 'Title is required';
        } elseif (mb_strlen($data['title']) > 255) {
            $error = 'Title may not be greater than 255 characters';
        } elseif ($data['experience'] === '') {
            $error = 'Experience is required';
        } elseif (mb_strlen($data['experience']) > 100) {
            $error = 'Experience may not be greater than 100 characters';
        } elseif ($data['no_of_openings'] < 1) {
            $error = 'Number of openings must be at least 1';
        } elseif ($data['location'] === '') {
            $error = 'Location is required';
        } elseif (mb_strlen($data['location']) > 255) {
            $error = 'Location may not be greater than 255 characters';
        } elseif ($data['description'] === '') {
            $error = 'Description is required';
        } elseif ($data['skill'] === '') {
            $error = 'Skill is required';
        }

        return [$data, $error];
    }

    private function flashOld(array $data, string $error): void
    {
        flash('error', $error);
        foreach ($data as $key => $value) {
            flash('old_' . $key, (string) $value);
        }
    }
}