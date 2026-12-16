/**
 * cart.js — Drawer keranjang belanja DcemilinYuk
 * Mengelola tambah/ubah/hapus item lewat endpoint JSON session Laravel.
 */
export function initCart(lenis) {
  const drawer = document.getElementById('cartDrawer')
  if (!drawer) return

  const itemsEl = document.getElementById('cartDrawerItems')
  const emptyEl = document.getElementById('cartDrawerEmpty')
  const subtotalEl = document.getElementById('cartDrawerSubtotal')
  const checkoutEl = document.getElementById('cartDrawerCheckout')
  const toastEl = document.getElementById('cartToast')

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
  const urls = {
    data: drawer.dataset.cartDataUrl,
    add: drawer.dataset.cartAddUrl,
    update: drawer.dataset.cartUpdateUrl,
    remove: drawer.dataset.cartRemoveUrl,
  }

  let toastTimer = null
  let pageDirty = false
  let currentCart = { items: [], count: 0, formatted_subtotal: 'Rp 0' }

  function showToast(message, type = 'success') {
    if (!toastEl) return
    toastEl.textContent = message
    toastEl.classList.toggle('cart-toast--error', type === 'error')
    toastEl.classList.add('cart-toast--visible')
    clearTimeout(toastTimer)
    toastTimer = setTimeout(() => toastEl.classList.remove('cart-toast--visible'), 2600)
  }

  function setBadges(count) {
    document.querySelectorAll('.js-cart-count').forEach((badge) => {
      badge.textContent = count
      badge.classList.toggle('is-empty', count === 0)
    })
  }

  function openDrawer() {
    drawer.classList.add('cart-drawer-backdrop--open')
    drawer.setAttribute('aria-hidden', 'false')
    document.body.classList.add('modal-open')
    document.body.style.overflow = 'hidden'
    if (lenis && typeof lenis.stop === 'function') lenis.stop()
  }

  function closeDrawer() {
    drawer.classList.remove('cart-drawer-backdrop--open')
    drawer.setAttribute('aria-hidden', 'true')
    document.body.classList.remove('modal-open')
    document.body.style.overflow = ''
    if (lenis && typeof lenis.start === 'function') lenis.start()

    // Halaman keranjang perlu disegarkan kalau isinya berubah dari drawer.
    if (pageDirty && document.querySelector('.cart-page')) {
      window.location.reload()
    }
  }

  function createItemRow(item) {
    const row = document.createElement('div')
    row.className = 'cart-item'
    row.dataset.productId = item.id
    row.dataset.quantity = item.quantity
    row.dataset.stock = item.stock

    const thumb = document.createElement('div')
    thumb.className = 'cart-item__thumb'
    const img = document.createElement('img')
    img.src = item.image
    img.alt = item.name
    img.loading = 'lazy'
    thumb.appendChild(img)

    const info = document.createElement('div')
    info.className = 'cart-item__info'

    const name = document.createElement('h4')
    name.className = 'cart-item__name'
    name.textContent = item.name

    const price = document.createElement('div')
    price.className = 'cart-item__price'
    price.textContent = `${item.formatted_price} / porsi`

    const qty = document.createElement('div')
    qty.className = 'cart-item__qty'

    const dec = document.createElement('button')
    dec.type = 'button'
    dec.className = 'cart-qty-btn js-cart-dec'
    dec.setAttribute('aria-label', `Kurangi ${item.name}`)
    dec.innerHTML = '<i class="fa-solid fa-minus"></i>'

    const qtyValue = document.createElement('span')
    qtyValue.className = 'cart-qty-value'
    qtyValue.textContent = item.quantity

    const inc = document.createElement('button')
    inc.type = 'button'
    inc.className = 'cart-qty-btn js-cart-inc'
    inc.setAttribute('aria-label', `Tambah ${item.name}`)
    inc.innerHTML = '<i class="fa-solid fa-plus"></i>'

    qty.append(dec, qtyValue, inc)
    info.append(name, price, qty)

    const aside = document.createElement('div')
    aside.className = 'cart-item__aside'

    const itemSubtotal = document.createElement('div')
    itemSubtotal.className = 'cart-item__subtotal'
    itemSubtotal.textContent = item.formatted_subtotal

    const remove = document.createElement('button')
    remove.type = 'button'
    remove.className = 'cart-item__remove js-cart-remove'
    remove.setAttribute('aria-label', `Hapus ${item.name}`)
    remove.innerHTML = '<i class="fa-solid fa-trash-can"></i>'

    aside.append(itemSubtotal, remove)
    row.append(thumb, info, aside)

    return row
  }

  function render(cart) {
    currentCart = cart

    if (itemsEl) {
      itemsEl.innerHTML = ''
      cart.items.forEach((item) => itemsEl.appendChild(createItemRow(item)))
    }

    if (emptyEl) emptyEl.hidden = cart.items.length > 0
    if (itemsEl) itemsEl.hidden = cart.items.length === 0
    if (subtotalEl) subtotalEl.textContent = cart.formatted_subtotal

    // Tombol "Lanjut" hanya aktif kalau sudah ada produk di keranjang.
    if (checkoutEl) {
      const isEmpty = cart.items.length === 0
      checkoutEl.classList.toggle('is-disabled', isEmpty)
      checkoutEl.setAttribute('aria-disabled', isEmpty ? 'true' : 'false')
      checkoutEl.setAttribute('tabindex', isEmpty ? '-1' : '0')
    }

    setBadges(cart.count)
  }

  async function request(url, method, body) {
    const response = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: JSON.stringify(body),
    })

    const data = await response.json().catch(() => null)

    if (!response.ok || !data || data.success === false) {
      throw new Error(data?.message || 'Terjadi kesalahan. Coba lagi ya.')
    }

    return data
  }

  async function loadCart() {
    try {
      const response = await fetch(urls.data, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      })
      const data = await response.json()
      render(data)
    } catch (error) {
      console.error('Gagal memuat keranjang:', error)
    }
  }

  async function changeQuantity(row, nextQuantity) {
    const productId = row.dataset.productId
    const stock = parseInt(row.dataset.stock, 10) || 99

    if (nextQuantity <= 0) {
      await removeItem(productId)
      return
    }

    if (nextQuantity > stock) {
      showToast(`Stok tersisa ${stock} porsi.`, 'error')
      return
    }

    try {
      const data = await request(urls.update, 'PUT', { product_id: productId, quantity: nextQuantity })
      render(data.cart)
      pageDirty = true
    } catch (error) {
      showToast(error.message, 'error')
    }
  }

  async function removeItem(productId) {
    try {
      const data = await request(urls.remove, 'DELETE', { product_id: productId })
      render(data.cart)
      pageDirty = true
      showToast(data.message)
    } catch (error) {
      showToast(error.message, 'error')
    }
  }

  // Tombol tambah ke keranjang di kartu produk
  document.addEventListener('click', async (event) => {
    const trigger = event.target.closest('.js-add-to-cart')
    if (!trigger) return

    event.preventDefault()

    if (trigger.disabled) return
    trigger.disabled = true

    try {
      const data = await request(urls.add, 'POST', {
        product_id: trigger.dataset.id,
        quantity: 1,
      })
      render(data.cart)
      // Produk tetap masuk keranjang tanpa membuka panel keranjang otomatis;
      // customer membukanya sendiri lewat tombol keranjang di navbar.
      showToast(data.message)
    } catch (error) {
      showToast(error.message, 'error')
    } finally {
      trigger.disabled = false
    }
  })

  // Buka drawer dari navbar / halaman keranjang
  document.querySelectorAll('.js-open-cart').forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
      event.preventDefault()
      openDrawer()
      loadCart()
    })
  })

  // Tutup drawer
  document.querySelectorAll('.js-close-cart').forEach((trigger) => {
    trigger.addEventListener('click', closeDrawer)
  })

  // "Tambah menu lagi": cukup tutup drawer, halaman tetap di tempat
  // (sama seperti tombol close di keranjang).
  document.querySelectorAll('.cart-drawer__continue').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault()
      closeDrawer()
    })
  })

  drawer.addEventListener('click', (event) => {
    if (event.target === drawer) closeDrawer()
  })

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && drawer.classList.contains('cart-drawer-backdrop--open')) {
      closeDrawer()
    }
  })

  // Kontrol jumlah / hapus item di dalam drawer
  if (itemsEl) {
    itemsEl.addEventListener('click', (event) => {
      const row = event.target.closest('.cart-item')
      if (!row) return

      const currentQuantity = parseInt(row.dataset.quantity, 10) || 1

      if (event.target.closest('.js-cart-inc')) {
        changeQuantity(row, currentQuantity + 1)
      } else if (event.target.closest('.js-cart-dec')) {
        changeQuantity(row, currentQuantity - 1)
      } else if (event.target.closest('.js-cart-remove')) {
        removeItem(row.dataset.productId)
      }
    })
  }

  // Sinkronkan badge dengan session yang sedang aktif.
  loadCart()
}
