<?php

use App\Models\Animal;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can browse the public catalog', function () {
    Animal::factory()->count(3)->create();

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('catalog/Index')
            ->has('animals.data', 3));
});

test('catalog supports search and filters', function () {
    Animal::factory()->create(['name' => 'Milo', 'species' => 'Kucing', 'gender' => 'male']);
    Animal::factory()->create(['name' => 'Buddy', 'species' => 'Anjing', 'gender' => 'male']);
    Animal::factory()->create(['name' => 'Luna', 'species' => 'Kucing', 'gender' => 'female']);

    $this->get(route('catalog.index', ['search' => 'mil']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 1)
            ->where('animals.data.0.name', 'Milo'));

    $this->get(route('catalog.index', ['species' => 'Kucing', 'gender' => 'female']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 1)
            ->where('animals.data.0.name', 'Luna'));
});

test('catalog paginates results', function () {
    Animal::factory()->count(15)->create();

    $this->get(route('catalog.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 12)
            ->where('animals.total', 15));
});

test('animal detail increments views', function () {
    $animal = Animal::factory()->create(['views' => 0]);

    $this->get(route('catalog.show', $animal))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('catalog/Show'));

    expect($animal->fresh()->views)->toBe(1);
});

test('missing animal returns 404', function () {
    $this->get('/catalog/999')->assertNotFound();
});
