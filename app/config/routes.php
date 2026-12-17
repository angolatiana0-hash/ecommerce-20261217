<?php
use App\Controllers\Controller;

// Publiques
Flight::route('GET /', [Controller::class, 'index']);