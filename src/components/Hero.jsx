export default function Hero() {
  return (
    <section className="bg-gradient-to-br from-clay-700 via-clay-600 to-clay-500 text-white">
      <div className="max-w-7xl mx-auto px-4 py-10 md:py-16 flex flex-col md:flex-row
                      items-center justify-between gap-8">
        {/* Text */}
        <div className="text-center md:text-left max-w-xl">
          <p className="text-clay-100 uppercase tracking-widest text-sm font-bold mb-2">
            Bienvenue chez ArtisanPro
          </p>
          <h1 className="text-4xl md:text-5xl font-display font-bold leading-tight mb-4">
            Le bon artisan,<br />
            pour <span className="text-gold">chaque besoin</span>.
          </h1>
          <p className="text-clay-100 text-lg mb-8 leading-relaxed">
            Plomberie, électricité, menuiserie, peinture, jardinage… Choisissez le service
            qu'il vous faut et décrivez votre projet. Un artisan qualifié vous recontacte
            sous 24h.
          </p>
          <div className="flex flex-wrap gap-3 justify-center md:justify-start">
            <a href="#services"
               className="bg-white text-clay-700 font-bold px-7 py-3 rounded-full
                          hover:bg-cream active:scale-95 transition-all shadow-lg">
              Voir les services
            </a>
            <a href="#comment-ca-marche"
               className="border-2 border-white text-white font-bold px-7 py-3 rounded-full
                          hover:bg-white/10 active:scale-95 transition-all">
              Comment ça marche
            </a>
          </div>
        </div>

        {/* Floating cards */}
        <div className="grid grid-cols-2 gap-3 flex-shrink-0">
          {[
            { emoji: '🚰', label: 'Plomberie', sub: 'Dès 60 €' },
            { emoji: '💡', label: 'Électricité', sub: 'Dès 65 €' },
            { emoji: '🪚', label: 'Menuiserie', sub: 'Dès 180 €' },
            { emoji: '🎨', label: 'Peinture', sub: 'Dès 15 €/m²' },
          ].map((card) => (
            <div key={card.label}
                 className="bg-white/15 backdrop-blur-sm border border-white/20 rounded-2xl
                            p-4 text-center hover:bg-white/25 transition-colors cursor-pointer">
              <div className="text-3xl mb-1">{card.emoji}</div>
              <p className="font-bold text-sm">{card.label}</p>
              <p className="text-clay-100 text-xs">{card.sub}</p>
            </div>
          ))}
        </div>
      </div>

      {/* Wave */}
      <div className="h-6 bg-cream" style={{
        clipPath: 'ellipse(55% 100% at 50% 100%)',
        marginTop: '-1px',
      }} />
    </section>
  )
}
