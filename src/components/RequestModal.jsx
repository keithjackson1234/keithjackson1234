import { useState } from 'react'
import { X, Calendar, AlertTriangle } from 'lucide-react'

const emptyForm = {
  name: '',
  phone: '',
  email: '',
  address: '',
  date: '',
  urgent: false,
  message: '',
}

export default function RequestModal({ item, onClose, onSubmit }) {
  const [form, setForm]     = useState(emptyForm)
  const [errors, setErrors] = useState({})

  function update(field, value) {
    setForm((f) => ({ ...f, [field]: value }))
    setErrors((e) => ({ ...e, [field]: null }))
  }

  function validate() {
    const next = {}
    if (!form.name.trim())    next.name    = 'Votre nom est requis.'
    if (!form.phone.trim())   next.phone   = 'Un numéro de téléphone est requis.'
    if (!form.email.trim()) {
      next.email = 'Votre email est requis.'
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
      next.email = 'Adresse email invalide.'
    }
    if (!form.address.trim()) next.address = 'L\'adresse d\'intervention est requise.'
    if (!form.message.trim()) next.message = 'Décrivez brièvement votre besoin.'
    setErrors(next)
    return Object.keys(next).length === 0
  }

  function handleSubmit(e) {
    e.preventDefault()
    if (!validate()) return
    onSubmit({ service: item, ...form })
  }

  return (
    <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4"
         onClick={onClose}>
      <div className="absolute inset-0 bg-black/50 backdrop-blur-sm" />

      <div
        className="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg
                   animate-fade-in overflow-hidden"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Header */}
        <div className="bg-gradient-to-r from-clay-700 to-clay-500 p-6 text-white relative">
          <button onClick={onClose}
                  className="absolute top-4 right-4 bg-white/20 hover:bg-white/30 rounded-full p-1.5 transition-colors">
            <X className="w-4 h-4" />
          </button>
          <div className="text-4xl mb-2">{item.emoji}</div>
          <h2 className="text-xl font-bold">{item.name}</h2>
          <p className="text-clay-100 text-sm mt-1">{item.description}</p>
          <p className="text-clay-100 text-sm mt-2 font-bold">
            Dès {item.priceFrom} € / {item.unit} · {item.duration}
          </p>
        </div>

        {/* Form */}
        <form onSubmit={handleSubmit} className="p-5 space-y-4 max-h-[60vh] overflow-y-auto">
          <div>
            <label className="font-bold text-clay-700 text-sm block mb-1">Nom complet</label>
            <input
              type="text"
              value={form.name}
              onChange={(e) => update('name', e.target.value)}
              placeholder="Jean Dupont"
              className={`w-full px-3 py-2.5 border-2 rounded-xl text-sm focus:outline-none transition-colors
                          ${errors.name ? 'border-red-300' : 'border-gray-200 focus:border-clay-400'}`}
            />
            {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-clay-700 text-sm block mb-1">Téléphone</label>
              <input
                type="tel"
                value={form.phone}
                onChange={(e) => update('phone', e.target.value)}
                placeholder="06 12 34 56 78"
                className={`w-full px-3 py-2.5 border-2 rounded-xl text-sm focus:outline-none transition-colors
                            ${errors.phone ? 'border-red-300' : 'border-gray-200 focus:border-clay-400'}`}
              />
              {errors.phone && <p className="text-red-500 text-xs mt-1">{errors.phone}</p>}
            </div>
            <div>
              <label className="font-bold text-clay-700 text-sm block mb-1">Email</label>
              <input
                type="email"
                value={form.email}
                onChange={(e) => update('email', e.target.value)}
                placeholder="vous@exemple.com"
                className={`w-full px-3 py-2.5 border-2 rounded-xl text-sm focus:outline-none transition-colors
                            ${errors.email ? 'border-red-300' : 'border-gray-200 focus:border-clay-400'}`}
              />
              {errors.email && <p className="text-red-500 text-xs mt-1">{errors.email}</p>}
            </div>
          </div>

          <div>
            <label className="font-bold text-clay-700 text-sm block mb-1">Adresse d'intervention</label>
            <input
              type="text"
              value={form.address}
              onChange={(e) => update('address', e.target.value)}
              placeholder="12 rue des Artisans, 75000 Paris"
              className={`w-full px-3 py-2.5 border-2 rounded-xl text-sm focus:outline-none transition-colors
                          ${errors.address ? 'border-red-300' : 'border-gray-200 focus:border-clay-400'}`}
            />
            {errors.address && <p className="text-red-500 text-xs mt-1">{errors.address}</p>}
          </div>

          <div>
            <label className="font-bold text-clay-700 text-sm block mb-1">
              Date souhaitée <span className="font-normal text-gray-400">(optionnel)</span>
            </label>
            <div className="relative">
              <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
              <input
                type="date"
                value={form.date}
                onChange={(e) => update('date', e.target.value)}
                className="w-full pl-9 pr-3 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                           focus:outline-none focus:border-clay-400 transition-colors"
              />
            </div>
          </div>

          <div>
            <label className="font-bold text-clay-700 text-sm block mb-1">Décrivez votre besoin</label>
            <textarea
              rows={3}
              value={form.message}
              onChange={(e) => update('message', e.target.value)}
              placeholder="Expliquez la nature des travaux, la surface, l'urgence…"
              className={`w-full px-3 py-2.5 border-2 rounded-xl text-sm resize-none focus:outline-none transition-colors
                          ${errors.message ? 'border-red-300' : 'border-gray-200 focus:border-clay-400'}`}
            />
            {errors.message && <p className="text-red-500 text-xs mt-1">{errors.message}</p>}
          </div>

          <label className="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
            <input
              type="checkbox"
              checked={form.urgent}
              onChange={(e) => update('urgent', e.target.checked)}
              className="w-4 h-4 accent-clay-500"
            />
            <AlertTriangle className="w-4 h-4 text-gold" />
            C'est urgent, je souhaite être recontacté rapidement
          </label>

          <button type="submit"
                  className="w-full bg-clay-500 hover:bg-clay-600 text-white font-bold
                             py-3.5 rounded-full transition-all active:scale-95 shadow-md">
            Envoyer ma demande
          </button>
        </form>
      </div>
    </div>
  )
}
