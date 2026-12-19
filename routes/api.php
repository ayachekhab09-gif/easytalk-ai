<?php

use App\Http\Controllers\Api\AiConversationController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\QuizAttemptController;
use App\Http\Controllers\Api\QuizController;
use Illuminate\Support\Facades\Route;

Route::apiResource('lessons', LessonController::class);
Route::apiResource('quizzes', QuizController::class);
Route::apiResource('quiz-attempts', QuizAttemptController::class)->only(['index', 'store', 'show']);
Route::apiResource('ai-conversations', AiConversationController::class)->only(['index', 'store', 'show']);