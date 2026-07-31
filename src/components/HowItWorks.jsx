import { MousePointerClick, ClipboardList, HardHat, ShieldCheck, Star, Clock } from 'lucide-react'

const steps = [
  {
    icon: MousePointerClick,
    title: '1. Choisissez le service',
    text: 'Parcourez nos services par métier et sélectionnez celui qui correspond à votre besoin.',
  },
  {
    icon: ClipboardList,
    title: '2. Décrivez votre projet',
    text: 'Renseignez vos coordonnées, l\'adresse d\'intervention et quelques détails sur les travaux.',
  },
  {
    icon: HardHat,
    title: '3. Un artisan vous contacte',
    text: 'Un professionnel qualifié étudie votre demande et vous recontacte sous 24h.',
  },
]

const trust = [
  { icon: ShieldCheck, label: 'Artisans vérifiés' },
  { icon: Clock,       label: 'Réponse sous 24h' },
  { icon: Star,        label: 'Clients satisfaits' },
]

export default function HowItWorks() {
  return (
    <section id="comment-ca-marche" className="max-w-7xl mx-auto px-4 py-14">
      <div className="text-center mb-10">
        <h2 className="text-2xl md:text-3xl font-bold text-clay-700">Comment ça marche ?</h2>
        <p className="text-gray-500 mt-2">Trois étapes simples pour trouver le bon artisan.</p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        {steps.map((step) => (
          <div key={step.title} className="card p-6 text-center">
            <div className="w-14 h-14 bg-clay-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <step.icon className="w-7 h-7 text-clay-600" />
            </div>
            <h3 className="font-bold text-clay-700 mb-2">{step.title}</h3>
            <p className="text-gray-500 text-sm leading-relaxed">{step.text}</p>
          </div>
        ))}
      </div>

      <div className="flex flex-wrap justify-center gap-8">
        {trust.map((t) => (
          <div key={t.label} className="flex items-center gap-2 text-clay-700 font-bold">
            <t.icon className="w-5 h-5 text-gold" />
            {t.label}
          </div>
        ))}
      </div>
    </section>
  )
}
