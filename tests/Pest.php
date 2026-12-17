<?php

use Tests\TestCase;

// Testes de Feature sobem o Laravel (HTTP, rotas). Os de Unit não: a regra é PHP puro.
pest()->extend(TestCase::class)->in('Feature');
