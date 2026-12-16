/**
 * app.js — Entry point DcemilinYuk (Laravel port)
 * Import semua modul JS dan jalankan semua animasi section,
 * setara komposisi App.tsx + tiap komponen versi React.
 */
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'

import { initLenis, scrollToSection } from './lenis-init'
import {
  initStaggerReveal,
  initTextReveal,
  initParallax,
  initClipReveal,
  initGalleryReveal,
} from './scroll-reveal'
import { initCart } from './cart'

gsap.registerPlugin(ScrollTrigger)

/* ============================================
   Navigation — scrolled state, mobile menu, smooth scroll
   ============================================ */
function initNavigation(lenis) {
  const navbar = document.getElementById('navbar')
  const toggle = document.getElementById('mobile-toggle')
  const mobileMenu = document.getElementById('mobile-menu')
  const navDropdown = document.getElementById('nav-dropdown')
  const navDropdownTrigger = navDropdown?.querySelector('.nav-dropdown__trigger')
  const mobileDropdown = document.getElementById('mobile-dropdown')
  const mobileDropdownTrigger = mobileDropdown?.querySelector('.mobile-dropdown__trigger')

  // Scroll blur effect
  const updateScrolledState = () => {
    if (navbar) {
      navbar.classList.toggle('navbar--scrolled', window.scrollY > 20)
    }
  }
  window.addEventListener('scroll', updateScrolledState, { passive: true })
  updateScrolledState()

  // Desktop dropdown ("Lainnya")
  function setDesktopDropdown(open) {
    if (!navDropdown || !navDropdownTrigger) return
    navDropdown.classList.toggle('is-open', open)
    navDropdownTrigger.setAttribute('aria-expanded', open ? 'true' : 'false')
  }

  if (navDropdown && navDropdownTrigger) {
    navDropdownTrigger.addEventListener('click', (e) => {
      e.stopPropagation()
      setDesktopDropdown(!navDropdown.classList.contains('is-open'))
    })

    navDropdown.addEventListener('mouseenter', () => setDesktopDropdown(true))
    navDropdown.addEventListener('mouseleave', () => setDesktopDropdown(false))

    navDropdown.querySelectorAll('a').forEach((item) => {
      item.addEventListener('click', () => setDesktopDropdown(false))
    })

    document.addEventListener('click', (e) => {
      if (!navDropdown.contains(e.target)) {
        setDesktopDropdown(false)
      }
    })

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        setDesktopDropdown(false)
      }
    })
  }

  // Mobile menu dropdown ("Lainnya")
  if (mobileDropdown && mobileDropdownTrigger) {
    mobileDropdownTrigger.addEventListener('click', () => {
      const nextOpen = !mobileDropdown.classList.contains('is-open')
      mobileDropdown.classList.toggle('is-open', nextOpen)
      mobileDropdownTrigger.setAttribute('aria-expanded', nextOpen ? 'true' : 'false')
    })
  }

  // Mobile menu toggle
  if (toggle && mobileMenu) {
    toggle.addEventListener('click', () => {
      toggle.classList.toggle('active')
      mobileMenu.classList.toggle('active')
    })
  }

  // Smooth scroll untuk semua link [data-scroll-to] jika target ada di halaman ini
  document.querySelectorAll('[data-scroll-to]').forEach((el) => {
    el.addEventListener('click', (e) => {
      const targetId = el.dataset.scrollTo
      const targetEl = document.getElementById(targetId)
      if (!targetEl) {
        if (toggle && mobileMenu) {
          toggle.classList.remove('active')
          mobileMenu.classList.remove('active')
        }
        return
      }

      e.preventDefault()
      if (toggle && mobileMenu) {
        toggle.classList.remove('active')
        mobileMenu.classList.remove('active')
      }

      scrollToSection(lenis, targetId)
    })
  })
}

/* ============================================
   Hero — word-by-word reveal (port Hero.tsx)
   ============================================ */
function initHero() {
  const title = document.getElementById('hero-title')
  const content = document.getElementById('hero-content')
  if (!title || !content) return

  const words = title.querySelectorAll('.hero-word')
  if (words.length) {
    gsap.set(words, { y: 40, opacity: 0 })
    gsap.to(words, {
      y: 0,
      opacity: 1,
      duration: 0.8,
      ease: 'power3.out',
      stagger: 0.05,
      delay: 2.8,
    })
  }

  gsap.fromTo(
    content,
    { opacity: 0, y: 30 },
    { opacity: 1, y: 0, duration: 1, ease: 'power3.out', delay: 3.2 }
  )
}

/* ============================================
   Products — filter tab kategori (port Products.tsx)
   ============================================ */
function initProductFilter() {
  const tabs = document.getElementById('product-tabs')
  const grid = document.getElementById('products-grid')
  if (!tabs || !grid) return

  // Reveal pertama kali saat section masuk viewport
  ScrollTrigger.create({
    trigger: grid,
    start: 'top 85%',
    once: true,
    onEnter: () => {
      const cards = grid.querySelectorAll('.product-card')
      gsap.fromTo(
        cards,
        { y: 30, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.6, ease: 'power3.out', stagger: 0.05 }
      )
    },
  })

  tabs.querySelectorAll('.product-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      const filter = tab.dataset.filter
      const maxVisible = parseInt(grid.dataset.maxVisible || '0', 10)

      tabs.querySelectorAll('.product-tab').forEach((t) => t.classList.remove('product-tab--active'))
      tab.classList.add('product-tab--active')

      const cards = grid.querySelectorAll('.product-card')
      let shown = 0
      cards.forEach((card) => {
        const matches = filter === 'all' || card.dataset.category === filter
        const show = matches && (!maxVisible || shown < maxVisible)
        if (show) shown++
        card.style.display = show ? '' : 'none'
      })

      gsap.fromTo(
        grid.querySelectorAll('.product-card:not([style*="none"])'),
        { y: 20, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.4, ease: 'power3.out', stagger: 0.03 }
      )
    })
  })
}

/* ============================================
   PeelReveal — horizontal bars peel away
   (port PeelReveal.tsx)
   ============================================ */
function initPeelReveal() {
  const section = document.getElementById('peel')
  const content = document.getElementById('peel-content')
  const barsContainer = document.getElementById('peel-bars')
  if (!section || !content || !barsContainer) return

  const BAR_COUNT = 6
  for (let i = 0; i < BAR_COUNT; i++) {
    const bar = document.createElement('div')
    bar.className = 'peel__bar'
    bar.style.height = `${100 / BAR_COUNT}%`
    bar.style.top = `${(i / BAR_COUNT) * 100}%`
    barsContainer.appendChild(bar)
  }

  const bars = barsContainer.querySelectorAll('.peel__bar')
  const halfIndex = BAR_COUNT / 2

  gsap.set(content, { opacity: 0, scale: 1.1 })

  const tl = gsap.timeline({
    scrollTrigger: {
      trigger: section,
      start: 'top 60%',
      toggleActions: 'play none none none',
    },
  })

  for (let i = 0; i < halfIndex; i++) {
    tl.to(bars[i], { yPercent: -200, duration: 0.8, ease: 'power3.inOut' }, i * 0.05)
  }
  for (let i = halfIndex; i < BAR_COUNT; i++) {
    tl.to(bars[i], { yPercent: 200, duration: 0.8, ease: 'power3.inOut' }, (BAR_COUNT - 1 - i) * 0.05)
  }

  tl.to(content, { opacity: 1, scale: 1, duration: 0.8, ease: 'power3.out' }, 0.3)
}

/* ============================================
   Featured — hero card + items slide-in
   (port Featured.tsx)
   ============================================ */
function initFeatured() {
  const layout = document.querySelector('[data-featured-reveal]')
  if (!layout) return

  const hero = layout.querySelector('.featured-hero')
  const items = layout.querySelectorAll('.featured-item')

  if (hero) {
    gsap.set(hero, { x: -60, opacity: 0 })
    gsap.to(hero, {
      x: 0,
      opacity: 1,
      duration: 1,
      ease: 'power3.out',
      scrollTrigger: { trigger: layout, start: 'top 75%' },
    })
  }

  if (items.length) {
    gsap.set(items, { x: 60, opacity: 0 })
    gsap.to(items, {
      x: 0,
      opacity: 1,
      duration: 0.8,
      ease: 'power3.out',
      stagger: 0.15,
      scrollTrigger: { trigger: layout, start: 'top 75%' },
    })
  }
}

/* ============================================
   SpecialtyDrinks — text scatter on hover
   (port SpecialtyDrinks.tsx)
   ============================================ */
function initSpecialty() {
  const list = document.querySelector('[data-specialty-list]')
  if (!list) return
  const items = list.querySelectorAll('.specialty-item')

  // Scroll reveal staggered
  gsap.fromTo(
    items,
    { y: 40, opacity: 0 },
    {
      y: 0,
      opacity: 1,
      duration: 0.7,
      stagger: 0.1,
      ease: 'power3.out',
      scrollTrigger: { trigger: list, start: 'top 85%' },
    }
  )

  // Scatter characters on hover
  items.forEach((item) => {
    const nameEl = item.querySelector('.specialty-item__name')
    const bgEl = item.querySelector('.specialty-item__bg')
    const descEl = item.querySelector('.specialty-item__desc')
    if (!nameEl || !bgEl || !descEl) return

    const text = nameEl.textContent || ''
    nameEl.innerHTML = ''
    ;[...text].forEach((char) => {
      const span = document.createElement('span')
      span.className = 'specialty-char'
      span.textContent = char === ' ' ? '\u00A0' : char
      nameEl.appendChild(span)
    })

    const chars = nameEl.querySelectorAll('.specialty-char')

    item.addEventListener('mouseenter', () => {
      gsap.to(bgEl, { opacity: 0.3, duration: 0.4 })
      gsap.to(chars, {
        x: () => gsap.utils.random(-30, 30),
        y: () => gsap.utils.random(-20, 20),
        rotation: () => gsap.utils.random(-15, 15),
        duration: 0.4,
        ease: 'power2.out',
        stagger: 0.01,
      })
      gsap.to(descEl, { opacity: 1, y: 0, duration: 0.4, delay: 0.1 })
    })

    item.addEventListener('mouseleave', () => {
      gsap.to(bgEl, { opacity: 0, duration: 0.3 })
      gsap.to(chars, { x: 0, y: 0, rotation: 0, duration: 0.5, ease: 'power3.out', stagger: 0.01 })
      gsap.to(descEl, { opacity: 0, y: 10, duration: 0.3 })
    })
  })
}

/* ============================================
   HorizontalScroll — GSAP pin + scrub
   (port HorizontalScroll.tsx)
   ============================================ */
function initHorizontalScroll() {
  const container = document.querySelector('[data-hscroll-container]')
  const strip = document.querySelector('[data-hscroll-strip]')
  if (!container || !strip) return

  // Nonaktifkan animasi horizontal di mobile
  if (window.innerWidth <= 768) {
    strip.querySelectorAll('.hscroll__item').forEach((item) => {
      gsap.set(item, { scale: 1, opacity: 1 })
      const label = item.querySelector('.hscroll__item-label')
      if (label) gsap.set(label, { opacity: 1, y: 0 })
    })
    return
  }

  const items = strip.querySelectorAll('.hscroll__item')
  const getTotalWidth = () => strip.scrollWidth - window.innerWidth

  const scrollTween = gsap.to(strip, {
    x: () => -getTotalWidth(),
    ease: 'none',
    scrollTrigger: {
      trigger: container,
      start: 'center center',
      end: () => `+=${getTotalWidth()}`,
      scrub: 1,
      pin: true,
      pinSpacing: true,
      anticipatePin: 1,
      invalidateOnRefresh: true,
    },
  })

  items.forEach((item, i) => {
    gsap.set(item, { scale: 0.9 })

    gsap.to(item, {
      scale: 1,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: container,
        start: () => `left+=${(i / items.length) * getTotalWidth() - window.innerWidth * 0.3} center`,
        end: () => `left+=${(i / items.length) * getTotalWidth() + window.innerWidth * 0.3} center`,
        scrub: 1,
        containerAnimation: scrollTween,
      },
    })

    const label = item.querySelector('.hscroll__item-label')
    if (label) {
      gsap.fromTo(
        label,
        { opacity: 0, y: 15 },
        {
          opacity: 1,
          y: 0,
          duration: 0.5,
          scrollTrigger: {
            trigger: container,
            start: () => `left+=${(i / items.length) * getTotalWidth() - window.innerWidth * 0.2} center`,
            end: () => `left+=${(i / items.length) * getTotalWidth()} center`,
            scrub: 1,
            containerAnimation: scrollTween,
          },
        }
      )
    }
  })

  setTimeout(() => ScrollTrigger.refresh(), 800)
}

/* ============================================
   About — stat counter animation (port About.tsx)
   ============================================ */
function initAboutStats() {
  const stats = document.querySelector('[data-stats-counter]')
  if (!stats) return

  stats.querySelectorAll('.about-stat__number').forEach((el) => {
    const target = parseInt(el.getAttribute('data-target') || '0', 10)
    const obj = { val: 0 }

    gsap.to(obj, {
      val: target,
      duration: 2,
      ease: 'power2.out',
      snap: { val: 1 },
      scrollTrigger: {
        trigger: el,
        start: 'top 85%',
        toggleActions: 'play none none none',
      },
      onUpdate: () => {
        el.textContent = Math.round(obj.val).toString()
      },
    })
  })
}

/* ============================================
   Testimonials — horizontal scroll saat halaman di-scroll
   ============================================ */
function initTestimonials() {
  const container = document.querySelector('[data-testimonials-container]')
  const track = document.querySelector('[data-testimonials-track]')
  if (!container || !track) return

  const progressBar = document.querySelector('[data-testimonials-progress]')

  // Di mobile, kartu bisa digeser langsung (native swipe) lewat CSS.
  if (window.innerWidth <= 768) {
    if (progressBar) progressBar.style.display = 'none'
    return
  }

  const getTotalWidth = () => Math.max(track.scrollWidth - container.clientWidth, 0)

  gsap.to(track, {
    x: () => -getTotalWidth(),
    ease: 'none',
    scrollTrigger: {
      trigger: container,
      start: 'center center',
      end: () => `+=${getTotalWidth()}`,
      scrub: 1,
      pin: true,
      pinSpacing: true,
      anticipatePin: 1,
      invalidateOnRefresh: true,
    },
  })

  if (progressBar) {
    gsap.fromTo(
      progressBar,
      { scaleX: 0 },
      {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: container,
          start: 'center center',
          end: () => `+=${getTotalWidth()}`,
          scrub: 1,
        },
      }
    )
  }

  setTimeout(() => ScrollTrigger.refresh(), 800)
}

/* ============================================
   CTA — scale-in banner (port CTA.tsx)
   ============================================ */
function initCTA() {
  const banner = document.querySelector('[data-cta-banner]')
  if (!banner) return

  gsap.fromTo(
    banner,
    { opacity: 0, scale: 0.95 },
    {
      opacity: 1,
      scale: 1,
      duration: 1,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: banner,
        start: 'top 85%',
        toggleActions: 'play none none none',
      },
    }
  )
}

/* ============================================
   Scroll progress bar (port App.tsx)
   ============================================ */
function initScrollProgress() {
  const progressBar = document.getElementById('scroll-progress')
  if (!progressBar) return

  gsap.to(progressBar, {
    scaleX: 1,
    ease: 'none',
    scrollTrigger: {
      trigger: document.body,
      start: 'top top',
      end: 'bottom bottom',
      scrub: 0.3,
    },
  })
}

/* ============================================
   Hero Banner Carousel (Takapedia Style)
   ============================================ */
function initHeroBannerCarousel() {
  const carousel = document.getElementById('banner-carousel')
  if (!carousel) return

  const slides = carousel.querySelectorAll('.banner-slide')
  const dots = carousel.querySelectorAll('.banner-dot')
  const prevBtn = document.getElementById('banner-prev')
  const nextBtn = document.getElementById('banner-next')

  if (!slides.length) return

  let current = 0
  let autoTimer = null
  const total = slides.length
  const intervalTime = 4500

  const updateSlide = (index) => {
    current = (index + total) % total

    slides.forEach((slide, i) => {
      if (i === current) {
        slide.classList.add('banner-slide--active')
        slide.setAttribute('aria-hidden', 'false')
      } else {
        slide.classList.remove('banner-slide--active')
        slide.setAttribute('aria-hidden', 'true')
      }
    })

    dots.forEach((dot, i) => {
      dot.classList.toggle('banner-dot--active', i === current)
      dot.setAttribute('aria-current', i === current ? 'true' : 'false')
    })
  }

  const nextSlide = () => updateSlide(current + 1)
  const prevSlide = () => updateSlide(current - 1)

  const startAuto = () => {
    stopAuto()
    autoTimer = setInterval(nextSlide, intervalTime)
  }

  const stopAuto = () => {
    if (autoTimer) {
      clearInterval(autoTimer)
      autoTimer = null
    }
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', (e) => {
      e.preventDefault()
      nextSlide()
      startAuto()
    })
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', (e) => {
      e.preventDefault()
      prevSlide()
      startAuto()
    })
  }

  dots.forEach((dot) => {
    dot.addEventListener('click', (e) => {
      e.preventDefault()
      const targetIndex = parseInt(dot.dataset.slide, 10)
      if (!isNaN(targetIndex)) {
        updateSlide(targetIndex)
        startAuto()
      }
    })
  })

  // Pause on hover
  carousel.addEventListener('mouseenter', stopAuto)
  carousel.addEventListener('mouseleave', startAuto)

  // Touch swipe gestures for mobile
  let touchStartX = 0
  let touchEndX = 0

  carousel.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX
  }, { passive: true })

  carousel.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX
    const diff = touchStartX - touchEndX
    if (Math.abs(diff) > 40) {
      if (diff > 0) {
        nextSlide()
      } else {
        prevSlide()
      }
      startAuto()
    }
  }, { passive: true })

  updateSlide(0)
  startAuto()
}

/* ============================================
   Category Cards — filter & scroll to products
   ============================================ */
function initCategoryCardActions() {
  const triggers = document.querySelectorAll('[data-category-filter]')
  if (!triggers.length) return

  triggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const catKey = trigger.dataset.categoryFilter
      if (!catKey) return

      // Find matching product tab
      const tab = document.querySelector(`.product-tab[data-filter="${catKey}"]`)
      if (tab) {
        tab.click()
      }

      // Smooth scroll to products
      const target = document.getElementById('products')
      if (target) {
        target.scrollIntoView({ behavior: 'smooth' })
      }
    })
  })
}

/* ============================================
   Hash awal — pastikan halaman yang dibuka dengan
   #section (mis. /#products dari tombol kembali di
   halaman katalog) benar-benar berhenti di section itu
   ============================================ */
function initInitialHashScroll(lenis) {
  const hash = window.location.hash.replace('#', '')
  if (!hash) return

  const target = document.getElementById(hash)
  if (!target) return

  // Tunggu reveal & ScrollTrigger selesai mengukur tinggi halaman.
  window.setTimeout(() => {
    const top = target.getBoundingClientRect().top

    // Sudah berada di section tujuan (browser sudah menggulir sendiri).
    if (top > -80 && top < 120) return

    scrollToSection(lenis, hash)
  }, 600)
}

/* ============================================
   Page scroll lock — dipakai popup konfirmasi agar
   halaman di belakangnya tidak ikut ter-scroll.

   Sengaja TIDAK memakai overflow: hidden pada html/body:
   body punya overflow-x: hidden, sehingga mengubah overflow
   html membuat body jadi scroll container sendiri dan
   position: sticky (card ringkasan kanan) ikut melompat.
   Cukup hentikan Lenis + cegah event scroll native.
   ============================================ */
function initPageScrollLock(lenis) {
  let locked = false

  const isInsideDialog = (target) =>
    target instanceof Element && Boolean(target.closest('.confirm-dialog, [data-lenis-prevent]'))

  const blockNativeScroll = (event) => {
    if (!locked || isInsideDialog(event.target)) return
    if (event.cancelable) event.preventDefault()
  }

  document.addEventListener('page-scroll-lock', (event) => {
    locked = Boolean(event.detail?.locked)

    if (!lenis) return

    if (locked) {
      lenis.stop()
    } else {
      lenis.start()
    }
  })

  // Perangkat touch / browser tanpa Lenis tetap terkunci tanpa mengubah layout.
  window.addEventListener('touchmove', blockNativeScroll, { passive: false })
  window.addEventListener('wheel', blockNativeScroll, { passive: false })

  window.addEventListener('keydown', (event) => {
    if (!locked) return

    const scrollKeys = [' ', 'Spacebar', 'ArrowUp', 'ArrowDown', 'PageUp', 'PageDown', 'Home', 'End']
    if (!scrollKeys.includes(event.key)) return

    const target = event.target
    if (
      target instanceof HTMLElement &&
      target.closest('input, textarea, select, button, a, [contenteditable="true"]')
    ) {
      return
    }

    event.preventDefault()
  })
}

/* ============================================
   Bootstrap — setara urutan mounting di App.tsx
   ============================================ */
function revealMain() {
  document.getElementById('main')?.classList.add('main--visible')
  ScrollTrigger.refresh()
  window.dispatchEvent(new Event('scroll'))
  window.dispatchEvent(new Event('resize'))
}

// Main content langsung tampil tanpa loading screen
revealMain()

// Lenis + GSAP sync (port useLenis.ts)
const lenis = initLenis()

// Navigasi & scroll progress
initNavigation(lenis)
initPageScrollLock(lenis)
initScrollProgress()

// Takapedia Hero Banner Carousel
initHeroBannerCarousel()
initCategoryCardActions()

// Animasi per section (port hooks useScrollReveal.ts)
initHero()
initStaggerReveal()
initTextReveal()
initParallax()
initClipReveal()
initGalleryReveal()
initPeelReveal()
initFeatured()
initSpecialty()
initHorizontalScroll()
initAboutStats()
initTestimonials()
initCTA()
initProductFilter()
initCart(lenis)
initInitialHashScroll(lenis)
