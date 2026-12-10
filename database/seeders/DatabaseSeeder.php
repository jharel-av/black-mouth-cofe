<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuarios del Sistema
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
                'rol' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'barista@blackmouth.pe'],
            [
                'name' => 'Barista Principal',
                'password' => Hash::make('password'),
                'rol' => 'barista',
            ]
        );

        // 2. Mesas de la Cafetería (Plazuela de Burgos)
        $m1 = Mesa::create(['numero' => 'Mesa 1', 'capacidad' => 2, 'ubicacion' => 'Terraza Plazuela', 'estado' => 'ocupada']);
        $m2 = Mesa::create(['numero' => 'Mesa 2', 'capacidad' => 4, 'ubicacion' => 'Salón Principal', 'estado' => 'libre']);
        $m3 = Mesa::create(['numero' => 'Mesa 3', 'capacidad' => 4, 'ubicacion' => 'Salón Principal', 'estado' => 'ocupada']);
        $m4 = Mesa::create(['numero' => 'Mesa 4', 'capacidad' => 2, 'ubicacion' => 'Barra Espresso', 'estado' => 'libre']);
        $m5 = Mesa::create(['numero' => 'Mesa 5', 'capacidad' => 6, 'ubicacion' => 'Terraza Plazuela', 'estado' => 'libre']);

        // 3. Categorías de la Carta
        $catEspresso = Categoria::create(['nombre' => 'Espresso Bar', 'icono' => '☕']);
        $catMetodos = Categoria::create(['nombre' => 'Filtrados de Especialidad', 'icono' => '⏳']);
        $catFrias = Categoria::create(['nombre' => 'Bebidas Frías & Iced', 'icono' => '🧊']);
        $catPanaderia = Categoria::create(['nombre' => 'Tostadas & Desayunos', 'icono' => '🥑']);
        $catPostres = Categoria::create(['nombre' => 'Pastelería Artesanal', 'icono' => '🍰']);
        $catOrigen = Categoria::create(['nombre' => 'Café de Origen en Grano', 'icono' => '🌾']);

        // 4. Productos de Black Mouth Academy Coffee Shop
        $pEspresso = Producto::create([
            'categoria_id' => $catEspresso->id,
            'nombre' => 'Espresso Doble',
            'descripcion' => 'Extracción corta e intensa con blend Mendoza lavado (notas a chocolate y mandarina)',
            'precio' => 7.50,
            'disponible' => true,
            'destacado' => true,
        ]);

        $pFlatWhite = Producto::create([
            'categoria_id' => $catEspresso->id,
            'nombre' => 'Flat White',
            'descripcion' => 'Doble ristretto con leche texturizada sedosa y microespuma fina',
            'precio' => 11.00,
            'disponible' => true,
            'destacado' => true,
        ]);

        $pCapuccino = Producto::create([
            'categoria_id' => $catEspresso->id,
            'nombre' => 'Capuccino Tradicional',
            'descripcion' => 'Espresso equilibrado con leche vaporizada y capa cremosa de cacao puro',
            'precio' => 10.00,
            'disponible' => true,
        ]);

        $pV60 = Producto::create([
            'categoria_id' => $catMetodos->id,
            'nombre' => 'Filtrado V60 (Geisha Rodríguez de Mendoza)',
            'descripcion' => 'Taza limpia y floral, notas a jazmín, miel de abeja y durazno',
            'precio' => 14.00,
            'disponible' => true,
            'destacado' => true,
        ]);

        $pAeropress = Producto::create([
            'categoria_id' => $catMetodos->id,
            'nombre' => 'Aeropress (Proceso Honey)',
            'descripcion' => 'Cuerpo sedoso y dulzor pronunciado con acidez cítrica brillante',
            'precio' => 12.00,
            'disponible' => true,
        ]);

        $pColdBrew = Producto::create([
            'categoria_id' => $catFrias->id,
            'nombre' => 'Cold Brew Nitro Tonic',
            'descripcion' => 'Café macerado 18 horas en frío, agua tónica artesanal y rodaja de naranja',
            'precio' => 13.50,
            'disponible' => true,
            'destacado' => true,
        ]);

        $pTostadaCecina = Producto::create([
            'categoria_id' => $catPanaderia->id,
            'nombre' => 'Tostada Campesina con Cecina de Chacha',
            'descripcion' => 'Pan de masa madre, palta fuerte, cecina ahumada regional y huevo pochado',
            'precio' => 18.00,
            'disponible' => true,
            'destacado' => true,
        ]);

        $pCheesecake = Producto::create([
            'categoria_id' => $catPostres->id,
            'nombre' => 'Cheesecake de Frutos Rojos Amazónicos',
            'descripcion' => 'Queso crema artesanal con mermelada reducida de sauco y mora silvestre',
            'precio' => 13.00,
            'disponible' => true,
        ]);

        $pBolsaCafe = Producto::create([
            'categoria_id' => $catOrigen->id,
            'nombre' => 'Bolsa Café de Especialidad 250g (Tueste Medio)',
            'descripcion' => 'Café arábica de altura (1,750 msnm), cultivo agroforestal bajo sombra',
            'precio' => 28.00,
            'disponible' => true,
        ]);

        // 5. Pedidos de Demostración
        $pedido1 = Pedido::create([
            'mesa_id' => $m1->id,
            'cliente' => 'Andrea Salazar',
            'tipo' => 'mesa',
            'metodo_pago' => 'yape',
            'total' => 25.00,
            'estado' => 'en_preparacion',
            'notas' => 'Cliente sentado frente a la pileta',
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido1->id,
            'producto_id' => $pV60->id,
            'cantidad' => 1,
            'precio_unitario' => 14.00,
            'subtotal' => 14.00,
            'instrucciones' => 'Moler en grano medio-fino',
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido1->id,
            'producto_id' => $pFlatWhite->id,
            'cantidad' => 1,
            'precio_unitario' => 11.00,
            'subtotal' => 11.00,
            'instrucciones' => 'Leche de avena',
        ]);

        $pedido2 = Pedido::create([
            'mesa_id' => $m3->id,
            'cliente' => 'Turistas (Grupo 2)',
            'tipo' => 'mesa',
            'metodo_pago' => 'tarjeta',
            'total' => 31.00,
            'estado' => 'pendiente',
            'notas' => 'Cuentas separadas si es posible',
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido2->id,
            'producto_id' => $pTostadaCecina->id,
            'cantidad' => 1,
            'precio_unitario' => 18.00,
            'subtotal' => 18.00,
            'instrucciones' => 'Bien tostado',
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido2->id,
            'producto_id' => $pCheesecake->id,
            'cantidad' => 1,
            'precio_unitario' => 13.00,
            'subtotal' => 13.00,
        ]);
    }
}
