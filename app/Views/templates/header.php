<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LMS System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php 
                $role = session()->get('role');
                echo $role === 'admin' ? base_url('admin/dashboard') : 
                     ($role === 'teacher' ? base_url('teacher/dashboard') : base_url('announcements'));
            ?>">
                <i class="bi bi-mortarboard"></i> LMS System
            </a>
            
            <?php if (session()->get('isLoggedIn')): ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <?php if (session()->get('role') !== 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php 
                                $role = session()->get('role');
                                echo $role === 'admin' ? base_url('admin/dashboard') : base_url('teacher/dashboard');
                            ?>">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('announcements') ?>">
                                <i class="bi bi-megaphone"></i> Announcements
                            </a>
                        </li>
                        
                        <?php if (session()->get('role') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-people"></i> Manage Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-gear"></i> System Settings</a>
                            </li>
                        <?php elseif (session()->get('role') === 'teacher'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-book"></i> My Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-clipboard-check"></i> Grades</a>
                            </li>
                        <?php elseif (session()->get('role') === 'student'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-journal-bookmark"></i> My Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-file-earmark-text"></i> Assignments</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= session()->get('username') ?>
                                <span class="badge bg-secondary"><?= ucfirst(session()->get('role')) ?></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container mt-4">