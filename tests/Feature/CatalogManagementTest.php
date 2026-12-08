<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

function catalogActingAdmin(): User
{
    $admin = User::factory()->create();

    foreach (Permissions::catalog() as $name) {
        $admin->givePermissionTo(Permission::findOrCreate($name));
    }

    test()->actingAs($admin);

    return $admin;
}

it('lists categories for a user with the manage products permission', function () {
    catalogActingAdmin();
    Category::create(['name' => 'Clothing']);

    $this->get(route('categories.index'))
        ->assertOk()
        ->assertSee('Clothing')
        ->assertSee('Create category');
});

it('creates a category', function () {
    catalogActingAdmin();

    $this->post(route('categories.store'), ['name' => 'Clothing'])
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', ['name' => 'Clothing']);
});

it('rejects creating a category with a duplicate name', function () {
    catalogActingAdmin();
    Category::create(['name' => 'Clothing']);

    $this->post(route('categories.store'), ['name' => 'Clothing'])
        ->assertSessionHasErrors('name');

    $this->assertDatabaseCount('categories', 1);
});

it('updates a category', function () {
    catalogActingAdmin();
    $category = Category::create(['name' => 'Clothing']);

    $this->put(route('categories.update', $category), ['name' => 'Apparel'])
        ->assertRedirect(route('categories.index'));

    expect($category->refresh()->name)->toBe('Apparel');
});

it('deletes an empty category', function () {
    catalogActingAdmin();
    $category = Category::create(['name' => 'Clothing']);

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('nulls the category on its products when a category is deleted', function () {
    catalogActingAdmin();
    $category = Category::create(['name' => 'Clothing']);
    $product = Product::factory()->create(['category_id' => $category->id]);

    $this->delete(route('categories.destroy', $category))->assertRedirect();

    expect($product->refresh()->category_id)->toBeNull();
});

it('creates a brand and a tag', function () {
    catalogActingAdmin();

    $this->post(route('brands.store'), ['name' => 'Acme'])->assertRedirect(route('brands.index'));
    $this->post(route('tags.store'), ['name' => 'trending'])->assertRedirect(route('tags.index'));

    $this->assertDatabaseHas('brands', ['name' => 'Acme']);
    $this->assertDatabaseHas('tags', ['name' => 'trending']);
});

it('forbids listing categories without the manage products permission', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('categories.index'))->assertForbidden();
});

it('assigns a category, brand, and tags when creating a product', function () {
    catalogActingAdmin();
    $category = Category::create(['name' => 'Clothing']);
    $brand = Brand::create(['name' => 'Acme']);
    $tag = Tag::create(['name' => 'trending']);

    $this->post(route('products.store'), [
        'name' => 'T-Shirt',
        'category_id' => $category->id,
        'brand_id' => $brand->id,
        'description' => 'Comfortable.',
        'tags' => [$tag->id],
    ])->assertRedirect();

    $product = Product::where('name', 'T-Shirt')->first();

    expect($product)->not->toBeNull()
        ->and($product->category_id)->toBe($category->id)
        ->and($product->brand_id)->toBe($brand->id)
        ->and($product->description)->toBe('Comfortable.')
        ->and($product->tags()->pluck('tags.id'))->toContain($tag->id);
});

it('replaces the tags on a product when it is updated', function () {
    catalogActingAdmin();
    $oldTag = Tag::create(['name' => 'old']);
    $newTag = Tag::create(['name' => 'new']);
    $product = Product::factory()->create();
    $product->tags()->attach($oldTag->id);

    $this->put(route('products.update', $product), [
        'name' => $product->name,
        'tags' => [$newTag->id],
    ])->assertRedirect();

    expect($product->refresh()->tags()->pluck('tags.id'))->toContain($newTag->id)
        ->and($product->tags()->pluck('tags.id'))->not->toContain($oldTag->id);
});

it('stores price and stock when creating a product', function () {
    catalogActingAdmin();

    $this->post(route('products.store'), [
        'name' => 'Canvas Tote Bag',
        'price' => 24.99,
        'stock' => 8,
    ])->assertRedirect();

    $product = Product::where('name', 'Canvas Tote Bag')->first();

    expect($product->price)->toBe('24.99')
        ->and($product->stock)->toBe(8);
});

it('rejects a negative product price', function () {
    catalogActingAdmin();

    $this->post(route('products.store'), [
        'name' => 'Broken',
        'price' => -5,
    ])->assertSessionHasErrors('price');
});
