export default function Hero() {
  return (
    <section className="bg-gradient-to-br from-sbgreen-700 via-sbgreen-600 to-sbgreen-500 text-white">
      <div className="max-w-7xl mx-auto px-4 py-10 md:py-16 flex flex-col md:flex-row
                      items-center justify-between gap-8">
        {/* Text */}
        <div className="text-center md:text-left max-w-xl">
          <p className="text-sbgreen-100 uppercase tracking-widest text-sm font-bold mb-2">
            Bienvenue chez StarBrew
          </p>
          <h1 className="text-4xl md:text-5xl font-display font-bold leading-tight mb-4">
            Votre moment café<br />
            <span className="text-sbgold">parfait</span> vous attend.
          </h1>
          <p className="text-sbgreen-100 text-lg mb-8 leading-relaxed">
            Commandez en quelques clics. Récupérez en boutique ou faites-vous livrer.
            Boissons artisanales, repas frais et douceurs maison.
          </p>
          <div className="flex flex-wrap gap-3 justify-center md:justify-start">
            <a href="#menu"
               className="bg-white text-sbgreen-700 font-bold px-7 py-3 rounded-full
                          hover:bg-sbcream active:scale-95 transition-all shadow-lg">
              Commander maintenant
            </a>
            <a href="#menu"
               className="border-2 border-white text-white font-bold px-7 py-3 rounded-full
                          hover:bg-white/10 active:scale-95 transition-all">
              Voir le menu
            </a>
          </div>
        </div>

        {/* Floating cards */}
        <div className="grid grid-cols-2 gap-3 flex-shrink-0">
          {[
            { emoji: '☕', label: 'Lattes & Espresso', sub: 'Dès 3,75 €' },
            { emoji: '🥤', label: 'Frappuccinos', sub: 'Dès 4,95 €' },
            { emoji: '🥐', label: 'Pâtisseries', sub: 'Dès 2,75 €' },
            { emoji: '🥗', label: 'Plats frais', sub: 'Dès 6,95 €' },
          ].map((card) => (
            <div key={card.label}
                 className="bg-white/15 backdrop-blur-sm border border-white/20 rounded-2xl
                            p-4 text-center hover:bg-white/25 transition-colors cursor-pointer">
              <div className="text-3xl mb-1">{card.emoji}</div>
              <p className="font-bold text-sm">{card.label}</p>
              <p className="text-sbgreen-100 text-xs">{card.sub}</p>
            </div>
          ))}
        </div>
      </div>

      {/* Wave */}
      <div className="h-6 bg-sbcream" style={{
        clipPath: 'ellipse(55% 100% at 50% 100%)',
        marginTop: '-1px',
      }} />
    </section>
  )
}
