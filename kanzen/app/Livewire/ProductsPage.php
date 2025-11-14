<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use Livewire\Attributes\Title;
use App\Models\Category;
use Livewire\Attributes\Url;

#[Title("Products - Kanzen")]
class ProductsPage extends Component
{
    use WithPagination;


    #[Url]
    public $selected_categories = [];


    #[Url]
    public $sort = 'latest';

    #[Url]
    public $featured;

    #[Url]
    public $on_sale;


    public function render()
    {
        $productQuery = Product::query()->where('is_active', 1);

        if(!empty($this->selected_categories)) {
            $productQuery->wherein('category_id', $this->selected_categories);
        }   


        if($this->featured) {
            $productQuery->where('is_featured', 1);
        }

        if($this->on_sale) {
            $productQuery->where('on_sale', 1);
        }

        if($this->sort == 'latest') {
            $productQuery->latest();
        }

        if($this->sort == 'price') {
            $productQuery->orderBy('price', 'asc');
        }

        return view('livewire.products-page', [
            'products' => $productQuery->paginate(9),
            'categories' => Category::where('is_active', 1)->get(['id', 'name'])
        ]);
    }
}