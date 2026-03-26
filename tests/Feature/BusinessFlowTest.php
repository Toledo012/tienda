<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_employee_account(): void
    {
        $manager = User::factory()->gerente()->create();

        $response = $this->actingAs($manager)->post('/gerente/empleados', [
            'name' => 'Nuevo Empleado',
            'email' => 'nuevo-empleado@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('manager.users.index', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'nuevo-empleado@example.com',
            'role' => User::ROLE_EMPLEADO,
        ]);
    }

    public function test_employee_and_manager_can_manage_products(): void
    {
        $employee = User::factory()->empleado()->create();
        $manager = User::factory()->gerente()->create();

        $employeeResponse = $this->actingAs($employee)->post('/inventario/products', [
            'name' => 'Producto Empleado',
            'description' => 'Creado por empleado',
            'price' => 99.99,
            'stock' => 10,
            'is_active' => 1,
        ]);
        $employeeResponse->assertRedirect(route('inventory.products.index', absolute: false));

        $managerResponse = $this->actingAs($manager)->post('/inventario/products', [
            'name' => 'Producto Gerente',
            'description' => 'Creado por gerente',
            'price' => 149.99,
            'stock' => 5,
            'is_active' => 1,
        ]);
        $managerResponse->assertRedirect(route('inventory.products.index', absolute: false));

        $this->assertDatabaseHas('products', ['name' => 'Producto Empleado']);
        $this->assertDatabaseHas('products', ['name' => 'Producto Gerente']);
    }

    public function test_home_lists_only_active_products(): void
    {
        Product::factory()->create([
            'name' => 'Producto Visible',
            'is_active' => true,
        ]);
        Product::factory()->create([
            'name' => 'Producto Oculto',
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertSee('Producto Visible');
        $response->assertDontSee('Producto Oculto');
    }
}
