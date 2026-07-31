import { Hammer, Phone, Search } from 'lucide-react'

export default function Header({ searchQuery, onSearchChange }) {
  return (
    <header className="sticky top-0 z-40 bg-clay-700 shadow-lg">
      <div className="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
        {/* Logo */}
        <div className="flex items-center gap-3 flex-shrink-0">
          <div className="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md">
            <Hammer className="w-5 h-5 text-clay-700" />
          </div>
          <div className="hidden sm:block">
            <span className="text-white font-display text-xl font-bold tracking-wide">
              ArtisanPro
            </span>
            <p className="text-clay-100 text-xs -mt-0.5 tracking-widest uppercase">
              Vos artisans de confiance
            </p>
          </div>
        </div>

        {/* Search bar */}
        <div className="flex-1 max-w-md relative">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-clay-300" />
          <input
            type="text"
            placeholder="Rechercher un service…"
            value={searchQuery}
            onChange={(e) => onSearchChange(e.target.value)}
            className="w-full pl-9 pr-4 py-2 rounded-full bg-white/10 border border-white/20
                       text-white placeholder-clay-200 text-sm
                       focus:outline-none focus:bg-white/20 focus:border-white/40 transition-all"
          />
        </div>

        {/* Right actions */}
        <div className="flex items-center gap-2 flex-shrink-0">
          <a href="tel:+33100000000"
             className="hidden sm:flex items-center gap-1.5 text-clay-100 hover:text-white
                        text-sm transition-colors px-2 py-1 rounded-lg hover:bg-white/10">
            <Phone className="w-4 h-4" />
            <span className="hidden md:inline">01 00 00 00 00</span>
          </a>

          <a
            href="#services"
            className="bg-gold hover:bg-yellow-500 text-white font-bold px-4 py-2 rounded-full
                       transition-all active:scale-95 shadow-md text-sm whitespace-nowrap"
          >
            Demander un devis
          </a>
        </div>
      </div>
    </header>
  )
}
