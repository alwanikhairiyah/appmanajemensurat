<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        return view('auth.admin.pengaturan.backup');
    }

    public function backup()
    {
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        $fileName =
            'backup_' .
            date('Y-m-d_H-i-s') .
            '.sql';

        $path =
            storage_path('app/' . $fileName);

        $command =
            "mysqldump --user={$username} --password={$password} {$database} > {$path}";

        exec($command);

        return response()->download($path)
                         ->deleteFileAfterSend(true);
    }

    public function restoreForm()
{
    return view('auth.admin.pengaturan.restore');
}
}