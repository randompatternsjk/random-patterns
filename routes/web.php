<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/quotes', function () {
    return view('quotes', [
        'quotes' => [
            [
                'id' => '1',
                'text' => 'And like “flow,” “natural” is one of the words behind
writer’s block.
So let’s suppose there’s no such thing as writer’s block.
There’s loss of confidence
And forgetting to think
And failing to prepare
And not reading enough
And giving up on patient
And hastening to write
And learning your audience
And never really trying to understand how sentences
work.
Above all, there’s never learning to trust yourself
Or your capacity to learn or think or perceive.',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['inspiration', 'life']
            ],
            [
                'id' => '2',
                'text' => 'brobrobrobro',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['deescalation', 'freends']
            ],
            [
                'id' => '3',
                'text' => 'nononono',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['boundaries', 'good advice']
            ]
        ]
    ]);
});

Route::get('/quotes/{id}', function($id) {
    $quotes = [
            [
                'id' => '1',
                'text' => 'And like “flow,” “natural” is one of the words behind
writer’s block.
So let’s suppose there’s no such thing as writer’s block.
There’s loss of confidence
And forgetting to think
And failing to prepare
And not reading enough
And giving up on patient
And hastening to write
And learning your audience
And never really trying to understand how sentences
work.
Above all, there’s never learning to trust yourself
Or your capacity to learn or think or perceive.',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['inspiration', 'life']
            ],
            [
                'id' => '2',
                'text' => 'brobrobrobro',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['deescalation', 'freends']
            ],
            [
                'id' => '3',
                'text' => 'nononono',
                'by' => 'Verlyn Klinkenborg',
                'from' => 'Several Short Sentences on Writing',
                'fromtype' => 'Book',
                'tags' => ['boundaries', 'good advice']
            ]
        ];

$quote = Arr::first($quotes, fn($quote) => $quote['id'] === $id);
return view ('quote', [ 'quote' => $quote]);
});
        

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
