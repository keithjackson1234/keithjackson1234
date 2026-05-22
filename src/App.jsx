import { useState, useCallback } from 'react'
import Header           from './components/Header'
import Hero             from './components/Hero'
import CategoryTabs     from './components/CategoryTabs'
import Menu             from './components/Menu'
import Cart             from './components/Cart'
import OrderConfirmation from './components/OrderConfirmation'
import Toast            from './components/Toast'

export default function App() {
  const [activeCategory, setActiveCategory] = useState('hot')
  const [searchQuery,    setSearchQuery]    = useState('')
  const [cart,           setCart]           = useState([])
  const [cartOpen,       setCartOpen]       = useState(false)
  const [toast,          setToast]          = useState(null)
  const [orderInfo,      setOrderInfo]      = useState(null)

  const cartCount = cart.reduce((s, i) => s + i.qty, 0)

  const showToast = useCallback((msg) => {
    setToast(msg)
  }, [])

  function addToCart(item) {
    setCart((prev) => {
      const exists = prev.find((i) => i.cartKey === item.cartKey)
      if (exists) {
        return prev.map((i) =>
          i.cartKey === item.cartKey ? { ...i, qty: i.qty + item.qty } : i
        )
      }
      return [...prev, item]
    })
    showToast(`${item.name} ajouté au panier !`)
  }

  function updateQty(cartKey, qty) {
    if (qty <= 0) {
      removeItem(cartKey)
    } else {
      setCart((prev) =>
        prev.map((i) => (i.cartKey === cartKey ? { ...i, qty } : i))
      )
    }
  }

  function removeItem(cartKey) {
    setCart((prev) => prev.filter((i) => i.cartKey !== cartKey))
  }

  function handleCheckout(total, promoApplied) {
    setCartOpen(false)
    setOrderInfo({ total, promoApplied })
    setCart([])
  }

  function handleCategoryChange(cat) {
    setActiveCategory(cat)
    setSearchQuery('')
  }

  return (
    <div className="min-h-screen bg-sbcream">
      <Header
        cartCount={cartCount}
        onCartOpen={() => setCartOpen(true)}
        searchQuery={searchQuery}
        onSearchChange={(q) => {
          setSearchQuery(q)
        }}
      />

      <Hero />

      <div id="menu">
        <CategoryTabs active={activeCategory} onChange={handleCategoryChange} />

        <main className="max-w-7xl mx-auto px-4 py-8">
          <div className="flex items-baseline justify-between mb-6">
            <h2 className="text-2xl font-bold text-sbgreen-700">
              {searchQuery
                ? `Résultats pour "${searchQuery}"`
                : {
                    hot:     'Boissons Chaudes ☕',
                    cold:    'Boissons Froides 🧊',
                    food:    'À Manger 🥐',
                    dessert: 'Desserts 🍰',
                  }[activeCategory]}
            </h2>
          </div>

          <Menu
            activeCategory={activeCategory}
            searchQuery={searchQuery}
            onAddToCart={addToCart}
          />
        </main>
      </div>

      {/* Footer */}
      <footer className="bg-sbgreen-700 text-sbgreen-100 mt-16 py-8 px-4">
        <div className="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-white rounded-full flex items-center justify-center">
              <span className="text-sbgreen-700 text-lg">☕</span>
            </div>
            <div>
              <p className="font-bold text-white">StarBrew</p>
              <p className="text-xs">Café & Repas — Fait avec ❤️</p>
            </div>
          </div>
          <p className="text-sm text-center">
            © {new Date().getFullYear()} StarBrew · Tous droits réservés
          </p>
          <div className="flex gap-4 text-sm">
            <a href="#" className="hover:text-white transition-colors">Mentions légales</a>
            <a href="#" className="hover:text-white transition-colors">Contact</a>
            <a href="#" className="hover:text-white transition-colors">FAQ</a>
          </div>
        </div>
      </footer>

      {/* Cart Drawer */}
      {cartOpen && (
        <Cart
          cart={cart}
          onClose={() => setCartOpen(false)}
          onUpdate={updateQty}
          onRemove={removeItem}
          onCheckout={handleCheckout}
        />
      )}

      {/* Order Confirmation */}
      {orderInfo && (
        <OrderConfirmation
          total={orderInfo.total}
          promoApplied={orderInfo.promoApplied}
          onClose={() => setOrderInfo(null)}
        />
      )}

      {/* Toast */}
      {toast && <Toast message={toast} onClose={() => setToast(null)} />}
    </div>
  )
}
