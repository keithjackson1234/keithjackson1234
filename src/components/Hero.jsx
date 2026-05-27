import { useRef } from 'react'
import { gsap } from 'gsap'
import { useGSAP } from '@gsap/react'

export default function Hero() {
  const containerRef = useRef(null)

  // Entrance timeline — scoped so selectors only match inside this section
  useGSAP(() => {
    const tl = gsap.timeline({ defaults: { ease: 'power2.out' } })

    tl.from('.hero-eyebrow', { y: -20, autoAlpha: 0, duration: 0.5 })
      .from('.hero-title',   { y:  30, autoAlpha: 0, duration: 0.6 }, '-=0.3')
      .from('.hero-body',    { y:  20, autoAlpha: 0, duration: 0.5 }, '-=0.3')
      .from('.hero-btns > *',{ y:  20, autoAlpha: 0, duration: 0.4, stagger: 0.12 }, '-=0.2')
      .from('.hero-card',    { y:  30, autoAlpha: 0, scale: 0.9,    duration: 0.45, stagger: 0.1 }, '-=0.3')
  }, { scope: containerRef })

  return (
    <section ref={containerRef}
             className="bg-gradient-to-br from-sbgreen-700 via-sbgreen-600 to-sbgreen-500 text-white">
      <div className="max-w-7xl mx-auto px-4 py-10 md:py-16 flex flex-col md:flex-row
                      items-center justify-between gap-8">

        {/* Text */}
        <div className="text-center md:text-left max-w-xl">
          <p className="hero-eyebrow text-sbgreen-100 uppercase tracking-widest text-sm font-bold mb-2">
            Bienvenue chez StarBrew
          </p>
          <h1 className="hero-title text-4xl md:text-5xl font-display font-bold leading-tight mb-4">
            Votre moment café<br />
            <span className="text-sbgold">parfait</span> vous attend.
          </h1>
          <p className="hero-body text-sbgreen-100 text-lg mb-8 leading-relaxed">
            Commandez en quelques clics. Récupérez en boutique ou faites-vous livrer.
            Boissons artisanales, repas frais et douceurs maison.
          </p>
          <div className="hero-btns flex flex-wrap gap-3 justify-center md:justify-start">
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
            { emoji: '🥤', label: 'Frappuccinos',      sub: 'Dès 4,95 €' },
            { emoji: '🥐', label: 'Pâtisseries',       sub: 'Dès 2,75 €' },
            { emoji: '🥗', label: 'Plats frais',       sub: 'Dès 6,95 €' },
          ].map((card) => (
            <div key={card.label}
                 className="hero-card bg-white/15 backdrop-blur-sm border border-white/20 rounded-2xl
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
