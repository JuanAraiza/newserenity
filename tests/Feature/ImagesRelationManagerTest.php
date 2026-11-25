<?php

namespace Tests\Feature;

use App\Filament\Resources\Properties\Pages\EditProperty;
use App\Filament\Resources\Properties\RelationManagers\ImagesRelationManager;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ImagesRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_set_cover_action_marks_selected_image_as_cover_and_unsets_others(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Casa relation manager',
            'slug' => 'casa-relation-manager',
        ]);

        $firstImage = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/one.jpg',
            'sort_order' => 1,
            'is_cover' => true,
        ]);

        $secondImage = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/two.jpg',
            'sort_order' => 2,
            'is_cover' => false,
        ]);

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $property,
            'pageClass' => EditProperty::class,
        ])
            ->assertTableActionVisible('set_cover', $secondImage)
            ->callTableAction('set_cover', $secondImage)
            ->assertTableActionHidden('set_cover', $secondImage);

        $firstImage->refresh();
        $secondImage->refresh();

        $this->assertFalse($firstImage->is_cover);
        $this->assertTrue($secondImage->is_cover);
    }

    public function test_reorder_table_updates_sort_order_persistently(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Casa reorder manager',
            'slug' => 'casa-reorder-manager',
        ]);

        $imageA = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/a.jpg',
            'sort_order' => 1,
            'is_cover' => true,
        ]);

        $imageB = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/b.jpg',
            'sort_order' => 2,
            'is_cover' => false,
        ]);

        $imageC = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/c.jpg',
            'sort_order' => 3,
            'is_cover' => false,
        ]);

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $property,
            'pageClass' => EditProperty::class,
        ])->call('reorderTable', [
            $imageC->getKey(),
            $imageA->getKey(),
            $imageB->getKey(),
        ]);

        $this->assertSame(1, $imageC->fresh()->sort_order);
        $this->assertSame(2, $imageA->fresh()->sort_order);
        $this->assertSame(3, $imageB->fresh()->sort_order);
    }

    public function test_bulk_normalize_order_reassigns_sort_order_from_one(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Casa normalize order',
            'slug' => 'casa-normalize-order',
        ]);

        $imageA = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/normalize-a.jpg',
            'sort_order' => 20,
            'is_cover' => true,
        ]);

        $imageB = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/normalize-b.jpg',
            'sort_order' => 5,
            'is_cover' => false,
        ]);

        $imageC = PropertyImage::query()->create([
            'property_id' => $property->id,
            'path' => 'properties/normalize-c.jpg',
            'sort_order' => 10,
            'is_cover' => false,
        ]);

        Livewire::test(ImagesRelationManager::class, [
            'ownerRecord' => $property,
            'pageClass' => EditProperty::class,
        ])
            ->assertTableBulkActionExists('normalize_order')
            ->callTableBulkAction('normalize_order', [$imageA, $imageB, $imageC]);

        $this->assertSame(1, $imageB->fresh()->sort_order);
        $this->assertSame(2, $imageC->fresh()->sort_order);
        $this->assertSame(3, $imageA->fresh()->sort_order);
    }
}
