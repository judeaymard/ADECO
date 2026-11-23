import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Composant Alpine pour le compte à rebours de l'événement (23 Avril 2026)
Alpine.data('simaCountdown', (targetDateStr = '2026-04-23T09:00:00') => ({
    days: 0,
    hours: 0,
    minutes: 0,
    seconds: 0,
    targetDate: new Date(targetDateStr).getTime(),
    init() {
        this.updateCountdown();
        setInterval(() => this.updateCountdown(), 1000);
    },
    updateCountdown() {
        const now = new Date().getTime();
        const difference = this.targetDate - now;

        if (difference > 0) {
            this.days = Math.floor(difference / (1000 * 60 * 60 * 24));
            this.hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            this.minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
            this.seconds = Math.floor((difference % (1000 * 60)) / 1000);
        } else {
            this.days = 0;
            this.hours = 0;
            this.minutes = 0;
            this.seconds = 0;
        }
    }
}));

// Gestion du preloader immersif avec mémorisation de session
Alpine.data('simaPreloader', () => ({
    loading: true,
    progress: 0,
    init() {
        // Si l'utilisateur a déjà vu le preloader pendant cette session, on l'affiche très brièvement ou on l'ignore
        const alreadyVisited = sessionStorage.getItem('sima_visited');
        if (alreadyVisited) {
            this.loading = false;
            return;
        }

        const interval = setInterval(() => {
            if (this.progress < 100) {
                this.progress += Math.floor(Math.random() * 15) + 5;
                if (this.progress > 100) this.progress = 100;
            } else {
                clearInterval(interval);
                setTimeout(() => {
                    this.loading = false;
                    sessionStorage.setItem('sima_visited', 'true');
                }, 350);
            }
        }, 120);
    }
}));

Alpine.start();

