
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blog des Lauréats — Hello World</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">

    <main class="max-w-4xl mx-auto px-4 py-12">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 space-y-6">

            <div class="border-b border-slate-100 pb-6">

                <span class="text-xs font-semibold bg-indigo-50 text-indigo-700">
                    Session 0 • Socle Technique Validé
                </span>

                <h1 class="mt-3 text-3xl font-bold">
                    Blog des Lauréats — Hello World
                </h1>

                <p class="mt-1 text-sm text-slate-600">
                    Vérification de la pile PHP <?php echo e($phpVersion); ?>,
                    Laravel <?php echo e($laravelVersion); ?> et Tailwind CSS.
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="p-4 rounded-xl border bg-slate-50">
                    <p class="text-xs font-semibold uppercase">
                        Runtime PHP
                    </p>

                    <p class="mt-1 text-lg font-bold">
                        PHP <?php echo e($phpVersion); ?>

                    </p>
                </div>

                <div class="p-4 rounded-xl border bg-slate-50">
                    <p class="text-xs font-semibold uppercase">
                        Framework
                    </p>

                    <p class="mt-1 text-lg font-bold">
                        Laravel <?php echo e($laravelVersion); ?>

                    </p>
                </div>

            </div>

        </div>

    </main>

</body>
</html>
<?php /**PATH E:\blog-des-laureats\src\resources\views/hello.blade.php ENDPATH**/ ?>