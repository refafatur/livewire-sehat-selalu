<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sehat Selalu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-100 dark:bg-[#161615]">
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-6xl flex flex-col lg:flex-row items-center lg:items-start justify-center lg:justify-between gap-8 lg:gap-16">
            <!-- Logo Section -->
            <div class="lg:flex-1 lg:max-w-sm lg:py-16 text-center lg:text-left">
                <div class="inline-block p-6 rounded-full bg-blue-500 mb-6">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h1 class="text-3xl lg:text-4xl font-bold text-blue-900 dark:text-white">Petugas Loket</h1>
                <p class="text-xl text-blue-600 dark:text-blue-300 mt-4">Rumah Sakit Sehat Selalu</p>
            </div>

            <!-- Login Card -->
            <div class="w-full max-w-md bg-white dark:bg-[#232323] rounded-xl shadow-xl overflow-hidden border border-blue-100">
                <div class="p-6 sm:p-8">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white text-center mb-6">
                        Login ke Akun Anda
                    </h2>

                    <form class="space-y-6" action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input id="email" name="email" type="email" autocomplete="email" required 
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-[#161615] text-gray-900 dark:text-white text-base transition duration-150 ease-in-out"
                                    placeholder="nama@example.com">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <input id="password" name="password" type="password" autocomplete="current-password" required
                                    class="appearance-none block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-[#161615] text-gray-900 dark:text-white text-base transition duration-150 ease-in-out"
                                    placeholder="••••••••">
                            </div>
                        </div>

                        @error('email')
                            <div class="bg-red-50 dark:bg-red-900/30 border border-red-300 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg">
                                <p class="text-sm">{{ $message }}</p>
                            </div>
                        @enderror

                        <div>
                            <button type="submit"
                                class="w-full flex justify-center items-center px-4 py-3 border border-transparent text-base font-semibold rounded-lg text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Masuk
                            </button>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white dark:bg-[#232323] text-gray-500 dark:text-gray-400">Atau masuk dengan</span>
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('google.login') }}" 
                                class="w-full flex justify-center items-center px-4 py-3 border border-gray-300 dark:border-gray-600 text-base font-semibold rounded-lg text-gray-700 dark:text-gray-200 bg-white dark:bg-[#161615] hover:bg-gray-50 dark:hover:bg-[#1c1c1c] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                                    <path fill="#EA4335" d="M12.0001 4.67676C14.4273 4.67676 16.6115 5.61871 18.2916 7.16594L22.2916 3.16594C19.9117 1.0091 16.1974 -0.324059 12.0001 -0.323242C7.30006 -0.323242 3.25006 2.28676 1.24006 6.00676L5.72006 9.37676C6.66006 6.71676 9.12006 4.67676 12.0001 4.67676Z"/>
                                    <path fill="#4285F4" d="M23.49 12.2728C23.49 11.4728 23.42 10.7228 23.3 9.99277H12V14.5928H18.47C18.18 16.0328 17.34 17.2828 16.12 18.1128L20.34 21.2928C22.64 19.1828 23.49 15.9928 23.49 12.2728Z"/>
                                    <path fill="#34A853" d="M5.72001 14.6228C5.47001 13.8228 5.33001 12.9728 5.33001 12.0028C5.33001 11.0328 5.47001 10.1828 5.72001 9.37277L1.24001 6.00277C0.320007 7.77277 -0.169993 9.81277 -0.169993 12.0028C-0.169993 14.1928 0.320007 16.2328 1.24001 18.0028L5.72001 14.6228Z"/>
                                    <path fill="#FBBC05" d="M12.0001 23.3228C15.1001 23.3228 17.7601 22.3428 19.7401 20.6828L15.5201 17.5028C14.5201 18.1928 13.3001 18.6228 12.0001 18.6228C9.12006 18.6228 6.66006 16.5828 5.72006 13.9228L1.24006 17.2928C3.25006 21.0128 7.31006 23.3228 12.0001 23.3228Z"/>
                                </svg>
                                Masuk dengan Google
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>