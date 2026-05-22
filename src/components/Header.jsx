import { ShoppingBag, MapPin, User, Search } from 'lucide-react'

export default function Header({ cartCount, onCartOpen, searchQuery, onSearchChange }) {
  return (
    <header className="sticky top-0 z-40 bg-sbgreen-700 shadow-lg">
      <div className="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
        {/* Logo */}
        <div className="flex items-center gap-3 flex-shrink-0">
          <div className="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md">
            <span className="text-sbgreen-700 text-xl">☕</span>
          </div>
          <div className="hidden sm:block">
            <span className="text-white font-display text-xl font-bold tracking-wide">
              StarBrew
            </span>
            <p className="text-sbgreen-100 text-xs -mt-0.5 tracking-widest uppercase">
              Café & Repas
            </p>
          </div>
        </div>

        {/* Search bar */}
        <div className="flex-1 max-w-md relative">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-sbgreen-400" />
          <input
            type="text"
            placeholder="Rechercher un produit…"
            value={searchQuery}
            onChange={(e) => onSearchChange(e.target.value)}
            className="w-full pl-9 pr-4 py-2 rounded-full bg-white/10 border border-white/20
                       text-white placeholder-sbgreen-200 text-sm
                       focus:outline-none focus:bg-white/20 focus:border-white/40 transition-all"
          />
        </div>

        {/* Right actions */}
        <div className="flex items-center gap-2 flex-shrink-0">
          <button className="hidden sm:flex items-center gap-1.5 text-sbgreen-100 hover:text-white
                             text-sm transition-colors px-2 py-1 rounded-lg hover:bg-white/10">
            <MapPin className="w-4 h-4" />
            <span className="hidden md:inline">Ma boutique</span>
          </button>

          <button className="text-sbgreen-100 hover:text-white p-2 rounded-lg hover:bg-white/10 transition-colors">
            <User className="w-5 h-5" />
          </button>

          <button
            onClick={onCartOpen}
            className="relative bg-sbgold hover:bg-yellow-500 text-white p-2 rounded-full
                       transition-all active:scale-95 shadow-md"
            aria-label={`Panier — ${cartCount} article${cartCount !== 1 ? 's' : ''}`}
          >
            <ShoppingBag className="w-5 h-5" />
            {cartCount > 0 && (
              <span className="absolute -top-1.5 -right-1.5 bg-sbgreen-700 text-white
                               text-xs font-bold w-5 h-5 rounded-full flex items-center
                               justify-center animate-bounce-in border-2 border-white">
                {cartCount > 99 ? '99+' : cartCount}
              </span>
            )}
          </button>
        </div>
      </div>
    </header>
  )
}
