<?php

include "model.php";

session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Aggiungi un nuovo task
if (isset($_GET['task'])) {
    $task = htmlspecialchars($_GET['task']);
    $_SESSION['tasks'][] = new Task($task);
}

// Elimina un task
if (isset($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    if (isset($_SESSION['tasks'][$index])) {
        unset($_SESSION['tasks'][$index]);
        $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }
}

// Modifica un task
if (isset($_GET['edit']) && isset($_GET['save'])) {
    $index = (int)$_GET['edit'];
    $newTask = htmlspecialchars($_GET['save']);
    if (isset($_SESSION['tasks'][$index])) {
        $_SESSION['tasks'][$index]->text = $newTask;
    }
    header("Location: index.php");
}

// Termina la sessione
if (isset($_GET['destroy'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$tasks = $_SESSION['tasks'];

