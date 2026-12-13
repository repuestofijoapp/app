<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\SystemSetting;
use App\Models\BannerSlide;
use App\Models\FeaturedProduct;
use App\Models\Product;
use App\Models\Make;
use App\Models\Category;

class SystemSettings extends Component
{
    use WithFileUploads;

    // ── Modo Mantenimiento Blindado ───────────────────────────────────────
    public bool $maintenance_mode = false;
    public string $maintenance_title = '';
    public string $maintenance_message = '';
    public string $maintenance_estimated_end = '';

    // ── Módulo búsqueda por placa / OEM / modelo ──────────────────────────
    public $enable_plate_search = true;
    public $enable_oem_search = true;
    public $enable_vehicle_search = true;

    // ── Módulo marcas de vehículos para venta ─────────────────────────────
    public array $disabled_makes = [];
    public array $available_makes = [];
    public string $make_search_term = '';
    public string $selected_make_to_toggle = '';

    // ── Gestión de banners ────────────────────────────────────────────────
    public $slides = [];

    // ── Cuadrícula de Categorías (Banner 2x2 en Home) ─────────────────────
    public bool $enable_home_category_grid = true;
    public array $home_category_cards = [];
    public array $categoryCardImages = [null, null, null, null];

    // ── Gestión de Novedades (Featured Products) ──────────────────────────
    public $featuredProducts = [];
    public $productSearchQuery = '';
    public $productSearchResults = [];

    // Formulario nuevo slide
    public $newSlideImage;
    public $newSlideTitle    = '';
    public $newSlideSubtitle = '';
    public $newSlideBtnText  = '';
    public $newSlideBtnUrl   = '';

    public function mount()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acceso denegado.');
        }

        $this->maintenance_mode          = SystemSetting::getBool('maintenance_mode', false);
        $this->maintenance_title         = SystemSetting::get('maintenance_title', 'Estamos mejorando nuestra plataforma') ?? '';
        $this->maintenance_message       = SystemSetting::get('maintenance_message', 'RepuestoFijo se encuentra en una breve pausa programada por optimización de servidores y seguridad. Estaremos de vuelta muy pronto.') ?? '';
        $this->maintenance_estimated_end = SystemSetting::get('maintenance_estimated_end', '') ?? '';

        $this->enable_plate_search        = SystemSetting::getBool('enable_plate_search', true);
        $this->enable_oem_search          = SystemSetting::getBool('enable_oem_search', true);
        $this->enable_vehicle_search      = SystemSetting::getBool('enable_vehicle_search', true);
        $this->enable_home_category_grid  = SystemSetting::getBool('enable_home_category_grid', true);
        $this->home_category_cards        = SystemSetting::getHomeCategoryCards();
        $this->disabled_makes      = SystemSetting::getDisabledMakes();
        $this->loadAvailableMakes();
        $this->loadSlides();
        $this->loadFeaturedProducts();
    }

    public function loadAvailableMakes()
    {
        $counts = Product::select('vehicle_make', \DB::raw('count(*) as total'))
            ->whereNotNull('vehicle_make')
            ->groupBy('vehicle_make')
            ->pluck('total', 'vehicle_make')
            ->toArray();

        $allMakes = Make::orderBy('name')->pluck('name')->toArray();
        $allUnique = array_unique(array_merge($allMakes, array_keys($counts)));

        $list = [];
        foreach ($allUnique as $makeName) {
            $upper = strtoupper(trim($makeName));
            if (empty($upper)) continue;
            $cnt = $counts[$upper] ?? 0;
            $list[] = [
                'name'          => $upper,
                'product_count' => $cnt,
            ];
        }

        // Sort: makes with products first (by count desc, then name asc)
        usort($list, function ($a, $b) {
            if ($a['product_count'] !== $b['product_count']) {
                return $b['product_count'] <=> $a['product_count'];
            }
            return strcmp($a['name'], $b['name']);
        });

        $this->available_makes = $list;
    }

    public function toggleMake(string $makeName)
    {
        $upper = strtoupper(trim($makeName));
        if (empty($upper)) return;

        if (in_array($upper, $this->disabled_makes, true)) {
            $this->disabled_makes = array_values(array_filter($this->disabled_makes, fn($m) => $m !== $upper));
            $message = "Marca «{$upper}» habilitada para la venta.";
        } else {
            $this->disabled_makes[] = $upper;
            $message = "Marca «{$upper}» pausada/deshabilitada para la venta.";
        }

        SystemSetting::setDisabledMakes($this->disabled_makes);
        $this->dispatch('notify', ['type' => 'success', 'message' => $message]);
    }

    public function applyMakeFromSelect()
    {
        if (!empty($this->selected_make_to_toggle)) {
            $this->toggleMake($this->selected_make_to_toggle);
            $this->selected_make_to_toggle = '';
        }
    }

    public function enableAllMakes()
    {
        $this->disabled_makes = [];
        SystemSetting::setDisabledMakes([]);
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Todas las marcas han sido habilitadas para venta.']);
    }

    private function loadSlides()
    {
        $this->slides = BannerSlide::orderBy('sort_order')->get()->toArray();
    }

    // ── Placa / OEM / Modelo ───────────────────────────────────────────────
    public function togglePlateSearch()
    {
        $this->enable_plate_search = !$this->enable_plate_search;
        SystemSetting::setBool('enable_plate_search', $this->enable_plate_search);
        session()->flash('success', 'Configuración de búsqueda por placa actualizada.');
    }

    public function toggleOemSearch()
    {
        $this->enable_oem_search = !$this->enable_oem_search;
        SystemSetting::setBool('enable_oem_search', $this->enable_oem_search);
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $this->enable_oem_search
                ? 'Búsqueda por código OEM habilitada.'
                : 'Búsqueda por código OEM ocultada en la vista pública.'
        ]);
    }

    public function toggleVehicleSearch()
    {
        $this->enable_vehicle_search = !$this->enable_vehicle_search;
        SystemSetting::setBool('enable_vehicle_search', $this->enable_vehicle_search);
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $this->enable_vehicle_search
                ? 'Selección por modelo de auto habilitada.'
                : 'Selección por modelo de auto ocultada en la vista pública.'
        ]);
    }

    public function toggleMaintenanceMode()
    {
        $this->maintenance_mode = !$this->maintenance_mode;
        SystemSetting::setBool('maintenance_mode', $this->maintenance_mode);

        $statusMsg = $this->maintenance_mode 
            ? '⚠️ Modo Mantenimiento Blindado ACTIVADO. El público general, bots y atacantes están bloqueados (HTTP 503).' 
            : '✅ Modo Mantenimiento DESACTIVADO. La plataforma pública está nuevamente online.';

        $this->dispatch('notify', [
            'type' => $this->maintenance_mode ? 'warning' : 'success',
            'message' => $statusMsg
        ]);
    }

    public function saveMaintenanceDetails()
    {
        SystemSetting::set('maintenance_title', trim($this->maintenance_title));
        SystemSetting::set('maintenance_message', trim($this->maintenance_message));
        SystemSetting::set('maintenance_estimated_end', trim($this->maintenance_estimated_end));

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Detalles del aviso de mantenimiento guardados correctamente.'
        ]);
    }

    // ── Banners ────────────────────────────────────────────────────────────
    public function addSlide()
    {

        $this->validate([
            'newSlideImage' => 'required|image|max:4096',
        ], [
            'newSlideImage.required' => 'Debes seleccionar una imagen.',
            'newSlideImage.image'    => 'El archivo debe ser una imagen.',
            'newSlideImage.max'      => 'La imagen no debe superar los 4MB.',
        ]);

        $path = $this->newSlideImage->store('banners', 'public');

        $count = BannerSlide::count();
        BannerSlide::create([
            'image_path'  => $path,
            'title'       => $this->newSlideTitle    ?: null,
            'subtitle'    => $this->newSlideSubtitle ?: null,
            'button_text' => $this->newSlideBtnText  ?: null,
            'button_url'  => $this->newSlideBtnUrl   ?: null,
            'sort_order'  => $count,
            'active'      => true,
        ]);

        $this->reset(['newSlideImage', 'newSlideTitle', 'newSlideSubtitle', 'newSlideBtnText', 'newSlideBtnUrl']);
        $this->loadSlides();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Slide de banner añadido correctamente.']);
    }

    public function toggleSlide($id)
    {
        $slide = BannerSlide::findOrFail($id);
        $slide->update(['active' => !$slide->active]);
        $this->loadSlides();
    }

    public function deleteSlide($id)
    {
        $slide = BannerSlide::findOrFail($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($slide->image_path);
        $slide->delete();
        $this->loadSlides();
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Slide eliminado.']);
    }

    public function moveUp($id)
    {
        $slide = BannerSlide::findOrFail($id);
        $prev  = BannerSlide::where('sort_order', '<', $slide->sort_order)->orderByDesc('sort_order')->first();
        if ($prev) {
            [$slide->sort_order, $prev->sort_order] = [$prev->sort_order, $slide->sort_order];
            $slide->save();
            $prev->save();
        }
        $this->loadSlides();
    }

    public function moveDown($id)
    {
        $slide = BannerSlide::findOrFail($id);
        $next  = BannerSlide::where('sort_order', '>', $slide->sort_order)->orderBy('sort_order')->first();
        if ($next) {
            [$slide->sort_order, $next->sort_order] = [$next->sort_order, $slide->sort_order];
            $slide->save();
            $next->save();
        }
        $this->loadSlides();
    }

    // ── Novedades (Featured Products) ──────────────────────────────────────
    private function loadFeaturedProducts()
    {
        $this->featuredProducts = FeaturedProduct::with('product')->orderBy('sort_order')->get()->toArray();
    }

    public function updatedProductSearchQuery()
    {
        if (strlen($this->productSearchQuery) >= 3) {
            $this->productSearchResults = Product::where('name', 'like', '%' . $this->productSearchQuery . '%')
                ->orWhere('oem_code', 'like', '%' . $this->productSearchQuery . '%')
                ->orWhere('supplier_code', 'like', '%' . $this->productSearchQuery . '%')
                ->take(10)
                ->get()
                ->toArray();
        } else {
            $this->productSearchResults = [];
        }
    }

    public function addFeaturedProduct($productId)
    {
        if (FeaturedProduct::where('product_id', $productId)->exists()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Este producto ya está en destacados.']);
            return;
        }

        $count = FeaturedProduct::count();
        FeaturedProduct::create([
            'product_id' => $productId,
            'sort_order' => $count,
            'active' => true,
        ]);

        $this->productSearchQuery = '';
        $this->productSearchResults = [];
        $this->loadFeaturedProducts();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Producto añadido a novedades.']);
    }

    public function toggleFeaturedProduct($id)
    {
        $fp = FeaturedProduct::findOrFail($id);
        $fp->update(['active' => !$fp->active]);
        $this->loadFeaturedProducts();
    }

    public function deleteFeaturedProduct($id)
    {
        FeaturedProduct::findOrFail($id)->delete();
        $this->loadFeaturedProducts();
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Producto destacado eliminado.']);
    }

    public function moveUpFeatured($id)
    {
        $fp = FeaturedProduct::findOrFail($id);
        $prev = FeaturedProduct::where('sort_order', '<', $fp->sort_order)->orderByDesc('sort_order')->first();
        if ($prev) {
            [$fp->sort_order, $prev->sort_order] = [$prev->sort_order, $fp->sort_order];
            $fp->save();
            $prev->save();
        }
        $this->loadFeaturedProducts();
    }

    public function moveDownFeatured($id)
    {
        $fp = FeaturedProduct::findOrFail($id);
        $next = FeaturedProduct::where('sort_order', '>', $fp->sort_order)->orderBy('sort_order')->first();
        if ($next) {
            [$fp->sort_order, $next->sort_order] = [$next->sort_order, $fp->sort_order];
            $fp->save();
            $next->save();
        }
        $this->loadFeaturedProducts();
    }

    public function toggleHomeCategoryGrid()
    {
        $this->enable_home_category_grid = !$this->enable_home_category_grid;
        SystemSetting::setBool('enable_home_category_grid', $this->enable_home_category_grid);
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $this->enable_home_category_grid
                ? 'Cuadrícula de categorías 2x2 habilitada en el Home.'
                : 'Cuadrícula de categorías 2x2 ocultada del Home.'
        ]);
    }

    public function saveHomeCategoryCards()
    {
        $this->validate([
            'home_category_cards.*.title' => 'required|string|max:80',
            'home_category_cards.*.subtitle' => 'nullable|string|max:160',
            'home_category_cards.*.category_id' => 'required|exists:categories,id',
            'home_category_cards.*.enabled' => 'boolean',
            'categoryCardImages.*' => 'nullable|image|max:3072',
        ]);

        $cards = $this->home_category_cards;
        foreach ($cards as $idx => $c) {
            $cards[$idx]['enabled'] = (bool) ($c['enabled'] ?? true);
        }
        foreach ($this->categoryCardImages as $idx => $uploadedFile) {
            if ($uploadedFile) {
                $path = $uploadedFile->store('category-banners', 'public');
                $cards[$idx]['image_path'] = 'storage/' . $path;
            }
        }

        SystemSetting::setHomeCategoryCards($cards);
        $this->home_category_cards = SystemSetting::getHomeCategoryCards();
        $this->categoryCardImages = [null, null, null, null];

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Banner de categorías 2x2 actualizado correctamente.'
        ]);
    }

    public function render()
    {
        return view('livewire.admin.system-settings', [
            'allCategories' => Category::with('parent')->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
