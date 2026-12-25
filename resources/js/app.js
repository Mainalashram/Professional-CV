/*
 * What moves and reacts on the public site. Without it the page still works: links, menu and form need no script.
 * After a change run "npm run build".
 * كل ما يتحرك ويتفاعل في الموقع العام، والصفحة تعمل بدونه لأن الروابط والقائمة والنموذج لا تحتاجه
 * بعد أي تعديل نفّذ أمر البناء
 */

const root = document.documentElement;
const rtl = root.dir === 'rtl';

// Visitors who asked their device for less motion
// الزائر الذي طلب من جهازه تقليل الحركة
const calm = matchMedia('(prefers-reduced-motion: reduce)');

// Short names for two things used many times below
// اختصاران لأمرين يتكرران كثيرًا في هذا الملف
const all = (selector, parent = document) => [...parent.querySelectorAll(selector)];
const setCurrent = (link, isCurrent) => (isCurrent ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current'));

/* Theme: the choice is shared with the admin panel, which keeps it under this key.
   الوضع الداكن: الاختيار محفوظ في المتصفح ومشترك مع لوحة التحكم */

const THEME_KEY = 'filament:theme:mode';
const themeButton = document.querySelector('[data-theme-toggle]');

const applyTheme = (dark) => {
    root.dataset.theme = dark ? 'dark' : 'light';
    themeButton?.setAttribute('aria-pressed', String(dark));
};

applyTheme(root.dataset.theme === 'dark');

themeButton?.addEventListener('click', () => {
    const dark = root.dataset.theme !== 'dark';
    localStorage.setItem(THEME_KEY, dark ? 'dark' : 'light');

    if (document.startViewTransition && !calm.matches) {
        document.startViewTransition(() => applyTheme(dark));
    } else {
        applyTheme(dark);
    }
});

// Follows the device until the visitor chooses.
// يتبع إعداد الجهاز إلى أن يختار الزائر بنفسه
matchMedia('(prefers-color-scheme: dark)').addEventListener('change', ({ matches }) => {
    if ((localStorage.getItem(THEME_KEY) ?? 'system') === 'system') {
        applyTheme(matches);
    }
});

/* Menu on small screens. It opens without this script; here it also closes by itself.
   القائمة على الشاشات الصغيرة: تُفتح بدون هذا الملف، وهنا تُغلق وحدها أيضًا */

const menu = document.querySelector('[data-menu]');

document.addEventListener('click', ({ target }) => {
    if (menu?.open && (target.closest('[data-menu] a') || !menu.contains(target))) {
        menu.open = false;
    }
});

menu?.addEventListener('keydown', ({ key }) => {
    if (key === 'Escape' && menu.open) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

/* The menu marks the part of the page that is being read.
   القائمة تعلّم القسم الذي يقرؤه الزائر الآن */

const reading = new IntersectionObserver(
    (entries) => {
        const topic = entries.findLast(({ isIntersecting }) => isIntersecting)?.target.dataset.topic;

        for (const link of topic ? all('[data-nav] a[href*="#"]') : []) {
            setCurrent(link, link.hash === `#${topic}`);
        }
    },
    // Only a thin band a third of the way down the screen counts.
    // المهم هو خط رفيع في ثلث الشاشة الأعلى
    { rootMargin: '-30% 0px -65%' },
);

all('[data-topic]').forEach((section) => reading.observe(section));

/* Skill bars fill and their numbers count when they come into view.
   أشرطة المهارات تمتلئ وأرقامها تعدّ عندما يصل إليها الزائر */

// Milliseconds
// بأجزاء الألف من الثانية
const COUNT_TIME = 1100;

const count = (element) => {
    const goal = Number(element.dataset.count);
    const start = performance.now();

    const step = (now) => {
        const progress = Math.min((now - start) / COUNT_TIME, 1);
        // Fast at first, slow at the end
        // سريع في البداية وبطيء في النهاية
        element.textContent = `${Math.round(goal * (1 - (1 - progress) ** 4))}%`;

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };

    requestAnimationFrame(step);
};

if (!calm.matches) {
    const seen = new IntersectionObserver(
        (entries) => {
            for (const { target, isIntersecting } of entries) {
                if (isIntersecting) {
                    seen.unobserve(target);
                    target.classList.replace('is-waiting', 'is-seen');
                    all('[data-count]', target).forEach(count);
                }
            }
        },
        { rootMargin: '0px 0px -12%' },
    );

    all('[data-animate]').forEach((element) => {
        element.classList.add('is-waiting');
        seen.observe(element);
    });
}

/* Project pictures: arrows, device buttons, and a window that enlarges them.
   صور المشاريع: الأسهم وأزرار الأجهزة ونافذة التكبير */

const viewer = document.querySelector('[data-viewer]');
const behavior = () => (calm.matches ? 'auto' : 'smooth');

// Opens the window at one picture. When it closes, onClose gets the last picture that was seen.
// يفتح النافذة على صورة معينة، وعند إغلاقها يعود الشريط إلى آخر صورة شوهدت
const openViewer = (links, first, onClose) => {
    let current;

    const show = (index) => {
        // After the last picture comes the first one again.
        // بعد آخر صورة نعود إلى الأولى
        current = (index + links.length) % links.length;
        const { href, dataset } = links[current];
        const picture = new Image();
        picture.src = href;
        picture.alt = links[current].querySelector('img').alt;

        viewer.querySelector('[data-viewer-stage]').replaceChildren(picture);
        viewer.querySelector('[data-viewer-caption]').textContent = `${dataset.caption} · ${dataset.device}`;
        viewer.querySelector('[data-viewer-position]').textContent = `${current + 1}/${links.length}`;
        // Loads the next picture ahead of time.
        // تحميل الصورة التالية مسبقًا
        new Image().src = links[(current + 1) % links.length].href;
    };

    // When the window closes, everything it listens to stops.
    // عند إغلاق النافذة يتوقف كل ما كانت تستمع إليه
    const closing = new AbortController();
    const listen = (target, type, handler) => target.addEventListener(type, handler, { signal: closing.signal });
    let touch;

    all('[data-viewer-step]', viewer).forEach((button) => {
        button.hidden = links.length < 2;
        listen(button, 'click', () => show(current + Number(button.dataset.viewerStep)));
    });
    listen(viewer, 'keydown', ({ key }) => {
        // In Arabic the pictures run from right to left, so the arrow keys swap.
        // في العربية تسير الصور من اليمين إلى اليسار، فيتبادل السهمان الدور
        const step = { ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1 }[key];
        step && show(current + step);
    });
    listen(viewer, 'pointerdown', ({ clientX }) => (touch = clientX));
    listen(viewer, 'pointerup', ({ clientX, pointerType }) => {
        const distance = clientX - touch;

        // A swipe of more than 50 pixels changes the picture.
        // سحب الإصبع أكثر من خمسين بكسل يغيّر الصورة
        if (pointerType === 'touch' && Math.abs(distance) > 50) {
            show(current + (distance > 0 === rtl ? 1 : -1));
        }
    });
    // A click beside the picture closes the window.
    // الضغط خارج الصورة يغلق النافذة
    listen(viewer, 'click', ({ target }) => target.matches('[data-viewer], [data-viewer-stage]') && viewer.close());
    listen(viewer, 'close', () => {
        closing.abort();
        onClose(current);
    });

    show(first);
    viewer.showModal();
};

// Each project has a strip of its own.
// لكل مشروع شريط صور خاص به
for (const gallery of all('[data-gallery]')) {
    const strip = gallery.querySelector('[data-gallery-strip]');
    const shots = [...strip.children];
    const links = shots.map((shot) => shot.querySelector('a'));
    const groups = all('[data-gallery-group]', gallery);
    const position = gallery.querySelector('[data-gallery-position]');
    let current = 0;
    // The last pictures cannot reach the start of the strip, so a chosen one stays marked until the visitor scrolls.
    // الصور الأخيرة لا تصل إلى بداية الشريط، لذلك تبقى الصورة المختارة معلّمة إلى أن يحرّكه الزائر
    let chosen = false;

    /**
     * How far a picture is from where the strip starts, positive in the reading direction.
     * بُعد الصورة عن بداية الشريط، وهو موجب باتجاه القراءة
     */
    const distance = (shot) => {
        const [from, to] = [strip.getBoundingClientRect(), shot.getBoundingClientRect()];
        const inset = parseFloat(getComputedStyle(strip).scrollPaddingInlineStart) || 0;

        return (rtl ? from.right - to.right : to.left - from.left) - inset;
    };

    // Remembers the current picture and marks the button of its device.
    // يحفظ الصورة الحالية ويعلّم زر جهازها
    const mark = (index) => {
        const { group } = shots[index].dataset;

        current = index;
        groups.forEach((link) => setCurrent(link, link.dataset.galleryGroup === group));
        shots.forEach((shot) => shot.classList.toggle('is-aside', shot.dataset.group !== group));

        if (position) {
            position.textContent = `${index + 1}/${shots.length}`;
        }
    };

    const show = (index) => {
        chosen = true;
        mark(Math.max(0, Math.min(index, shots.length - 1)));
        strip.scrollBy({ left: distance(shots[current]) * (rtl ? -1 : 1), behavior: behavior() });
    };

    ['wheel', 'touchmove', 'keydown', 'pointerdown'].forEach((type) => strip.addEventListener(type, () => (chosen = false), { passive: true }));

    // While the visitor scrolls, the picture nearest to the start is the current one.
    // أثناء التمرير تكون الصورة الأقرب إلى البداية هي الحالية
    strip.addEventListener('scroll', () => {
        if (!chosen) {
            const offsets = shots.map((shot) => Math.abs(distance(shot)));
            mark(offsets.indexOf(Math.min(...offsets)));
        }
    }, { passive: true });

    groups.forEach((link) => link.addEventListener('click', (event) => {
        event.preventDefault();
        show(shots.findIndex((shot) => shot.dataset.group === link.dataset.galleryGroup));
    }));

    all('[data-gallery-step]', gallery).forEach((button) => button.addEventListener('click', () => {
        const next = current + Number(button.dataset.galleryStep);
        show((next + shots.length) % shots.length);
    }));

    links.forEach((link, index) => link.addEventListener('click', (event) => {
        // Opening a picture in a new tab still works.
        // يبقى فتح الصورة في نافذة جديدة ممكنًا
        if (!event.ctrlKey && !event.metaKey && !event.shiftKey) {
            event.preventDefault();
            openViewer(links, index, show);
        }
    }));

    mark(0);

    // Nothing to scroll to when every picture is already in view.
    // إذا ظهرت كل الصور معًا فلا داعي للأزرار
    new ResizeObserver(() => gallery.classList.toggle('gallery-fits', strip.scrollWidth <= strip.clientWidth + 1)).observe(strip);
}

/* One click sends one message. The button works again when the visitor comes back to the page.
   كل ضغطة ترسل رسالة واحدة، ويعمل الزر من جديد إذا رجع الزائر إلى الصفحة */

const form = document.querySelector('[data-contact-form]');
const submit = form?.querySelector('[type="submit"]');

form?.addEventListener('submit', () => (submit.disabled = true));
addEventListener('pageshow', () => submit && (submit.disabled = false));
