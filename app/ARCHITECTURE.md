# Struktur Folder Aplikasi

Berikut adalah struktur folder `app/` setelah refactoring arsitektur:

```
app/
├── Http/
│   ├── Controllers/
│   │   └── MovieController.php     ← Thin controller (hanya request → service → response)
│   ├── Middleware/
│   └── Kernel.php
│
├── Interfaces/                     ← [BARU] Contract/Interface untuk Repository
│   ├── MovieRepositoryInterface.php
│   └── CategoryRepositoryInterface.php
│
├── Models/
│   ├── Movie.php
│   ├── Category.php
│   └── User.php
│
├── Providers/
│   └── AppServiceProvider.php      ← Register binding Interface → Repository
│
├── Repositories/                   ← [BARU] Implementasi akses database (Eloquent)
│   ├── MovieRepository.php
│   └── CategoryRepository.php
│
└── Services/                       ← [BARU] Logika bisnis aplikasi
    └── MovieService.php
```

## Alur Dependency

```
MovieController
    └── MovieService             (via constructor injection)
            ├── MovieRepositoryInterface    → MovieRepository
            └── CategoryRepositoryInterface → CategoryRepository
                                                  └── Eloquent Model (Movie / Category)
```

## Prinsip yang Diterapkan

- **Single Responsibility Principle (SRP)**: Setiap class hanya punya satu tanggung jawab.
- **Dependency Inversion Principle (DIP)**: Controller dan Service bergantung pada abstraksi (interface), bukan implementasi konkret.
- **Separation of Concerns**: Controller, Service, Repository, dan Model terpisah dengan jelas.
