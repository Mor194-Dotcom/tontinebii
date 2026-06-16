<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="text-center my-auto">
            <span>&copy; {{ date('Y') }} TontineBii - Gestion des tontines familiales</span>
            <br>
            <small>Version 1.0 | Développé avec ❤️ par MorDotcom</small>
            <div class="mt-2">
                <a href="#" class="text-gray-600 me-2"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-gray-600 me-2"><i class="fab fa-youtube"></i></a>
                <a href="#" class="text-gray-600"><i class="fab fa-tiktok"></i></a>
            </div>
            @auth
                <div class="mt-2">
                    <small>Connecté en tant que : {{ Auth::user()->profil }}</small>
                </div>
            @endauth
        </div>
    </div>
</footer>
