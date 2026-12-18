require('../bootstrap');
window.Cookies = require('../cookie');
window.jQuery = require('jquery');
window.$ = window.jQuery;
require('owl.carousel');

let domReady = () => {

    const themeButton = document.querySelector('#readable');
    themeButton?.addEventListener('click', () => {
        const dark = document.body.classList.toggle('dark');
        Cookies.set('skin', dark ? 'dark' : 'default');
        themeButton.setAttribute('aria-pressed', String(dark));
        themeButton.querySelector('i').className = 'fa-solid ' + (dark ? 'fa-sun' : 'fa-moon');
    });

    const languageSwitcher = document.querySelector('.frontend-language-switcher');
    if (languageSwitcher) {
        languageSwitcher.addEventListener('change', (event) => {
            window.location.href = event.target.value;
        });
    }

    let resizeCard = () => {
        document.querySelectorAll('.home img + a').forEach((element) => {
            if (!element.previousElementSibling.onload) {
                if (element.previousElementSibling.height > 0) {
                    element.previousElementSibling.loaded = true;
                }
                element.previousElementSibling.onload = () => {
                    element.previousElementSibling.loaded = true;
                    element.style.height = element.previousElementSibling.height + 'px';
                }
            }
            if (element.previousElementSibling.loaded) {
                element.style.height = element.previousElementSibling.height + 'px';
                if (element.parentNode.lastElementChild.nodeName !== 'A') {
                    element.parentNode.lastElementChild.style.width = (element.previousElementSibling.width - 1) + 'px';
                    element.parentNode.lastElementChild.style.height = element.previousElementSibling.height + 'px';
                }
            }
        });
    };

    resizeCard();

    window.addEventListener('resize', () => {
        resizeCard();
    });

    let activeDiv;

    document.querySelector('body').addEventListener('mousemove', (event) => {
        if (activeDiv) {
            if (!event.target.closest('[data-src]')) {
                activeDiv.appendVideo();
                if (activeDiv.lastElementChild.nodeName !== 'A') {
                    activeDiv.video.pause();
                    activeDiv.lastElementChild.classList.toggle('show');
                }
                clearInterval(activeDiv.int);
                activeDiv = false;
            }
        }
    });

    document.querySelectorAll('[data-src]').forEach((div) => {

        div.int = 0;

        div.appendVideo = () => {
            if (div.video) {
                div.video.play();
            }
            // one second
            if (div.interest >= 2) {
                clearInterval(div.int);
                div.interest = 'end';
                let video = document.createElement('video');
                let src = document.createElement('source');
                video.autoplay = true;
                video.muted = true;
                video.controls = false;
                video.classList.add('video-js');
                video.setAttribute('preload', 'auto');
                video.setAttribute('data-setup', '{}');
                video.id = '_' + makeid();
                src.src = div.getAttribute('data-src');
                src.type = 'video/mp4';
                video.appendChild(src);
                div.appendChild(video);
                div.video = video;
                if (window.videojs) {
                    div.video = videojs(video.id);
                }
                div.lastElementChild.style.width = (div.firstElementChild.width - 1) + 'px';
                div.lastElementChild.style.height = div.firstElementChild.height + 'px';
                setTimeout(() => {
                    div.lastElementChild.classList.toggle('show');
                }, 200);
            }
        }

        div.addEventListener('mouseenter', () => {
            div.appendVideo();

            activeDiv = div;
            if (div.lastElementChild.nodeName !== 'A') {
                div.lastElementChild.classList.toggle('show');
            }
            div.int = setInterval(() => {
                if (div.interest === 'end') return;
                if (!div.interest) {
                    div.interest = 1;
                } else {
                    div.interest++;
                }
                div.appendVideo();
            }, 500);
        });
    });
}

if (document.readyState === 'complete' || document.readyState === 'interactive') {
    domReady();
} else {
    document.addEventListener('DOMContentLoaded', () => {
        domReady();
    });
}
