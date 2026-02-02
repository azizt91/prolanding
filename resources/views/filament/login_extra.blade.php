<div class="mt-4 p-4 border rounded-lg bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-center">
    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Demo Credentials:</p>
    <div class="cursor-pointer group hover:bg-white dark:hover:bg-gray-800 hover:shadow-md transition-all p-2 rounded-md border border-transparent hover:border-gray-200 dark:hover:border-gray-700"
         x-on:click="$wire.set('data.email', 'admin@morasha.co.id'); $wire.set('data.password', 'password');">
        <p class="text-sm text-gray-800 dark:text-gray-200">Email: <strong>admin@morasha.co.id</strong></p>
        <p class="text-sm text-gray-800 dark:text-gray-200">Password: <strong>password</strong></p>
        <p class="text-xs text-blue-600 dark:text-blue-400 mt-1 group-hover:underline">(Click to Auto Fill)</p>
    </div>
</div>
