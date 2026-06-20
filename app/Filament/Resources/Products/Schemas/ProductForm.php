<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Petani')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('sales_channel')
                    ->label('Metode Penjualan')
                    ->options([
                        Product::SALES_CHANNEL_MANDIRI => 'Jual Mandiri',
                        Product::SALES_CHANNEL_GAPOKTAN => 'Melalui Gapoktan',
                    ])
                    ->default(Product::SALES_CHANNEL_MANDIRI)
                    ->required(),
                Select::make('gapoktan_id')
                    ->label('Gapoktan')
                    ->relationship('gapoktan', 'nama_gapoktan')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->options([
                        Product::STATUS_PENDING_GAPOKTAN => 'Menunggu Gapoktan',
                        Product::STATUS_PUBLISHED => 'Tampil di Marketplace',
                        Product::STATUS_REJECTED => 'Ditolak',
                    ])
                    ->default(Product::STATUS_PUBLISHED)
                    ->required(),
                TextInput::make('nama_produk')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255),
                TextInput::make('harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                TextInput::make('stok')
                    ->numeric()
                    ->required(),
                Select::make('kategori')
                    ->label('Kategori Produk')
                    ->options(Product::CATEGORIES)
                    ->required()
                    ->native(false),
                Toggle::make('is_featured')
                    ->label('Tampilkan di Landing Page')
                    ->helperText('Produk yang di-pin tampil lebih dulu. Maksimal 3 produk di landing page; sisa slot diisi otomatis dari produk terlaris.')
                    ->inline(false),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                FileUpload::make('gambar')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->columnSpanFull(),
            ]);
    }
}
