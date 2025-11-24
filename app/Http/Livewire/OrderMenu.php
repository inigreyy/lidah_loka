<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Menu;

class OrderMenu extends Component
{
    public $menus;
    public $ordered = [];
    public $message = '';

    public function mount()
    {
        // Load latest 8 menus like in home controller
        $this->menus = Menu::latest()->take(8)->get();
    }

    public function order($menuId)
    {
        $menu = $this->menus->firstWhere('id', $menuId);
        if ($menu) {
            if (!in_array($menu->id, $this->ordered)) {
                $this->ordered[] = $menu->id;
                $this->message = "Anda telah menambahkan '{$menu->name}' ke pesanan.";
            } else {
                $this->message = "Menu '{$menu->name}' sudah ditambahkan sebelumnya.";
            }
        } else {
            $this->message = "Menu tidak ditemukan.";
        }

        // Clear message after 3 seconds
        $this->dispatchBrowserEvent('order-message', ['message' => $this->message]);
        $this->resetMessageAfterDelay();
    }

    public function resetMessageAfterDelay()
    {
        // Use Livewire's dispatch browser event to clear message after delay in front-end
        $this->dispatchBrowserEvent('clear-order-message');
    }

    public function render()
    {
        return view('livewire.order-menu');
    }
}
