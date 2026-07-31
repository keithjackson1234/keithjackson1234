import { useState, useCallback } from 'react'
import Header              from './components/Header'
import Hero                from './components/Hero'
import ServiceCategories    from './components/ServiceCategories'
import Services             from './components/Services'
import RequestModal         from './components/RequestModal'
import RequestConfirmation  from './components/RequestConfirmation'
import HowItWorks           from './components/HowItWorks'
import Toast                from './components/Toast'
import { categories } from './data/services'

export default function App() {
  const [activeCategory, setActiveCategory] = useState('all')
  const [searchQuery,    setSearchQuery]    = useState('')
  const [selectedService, setSelectedService] = useState(null)
  const [lastRequest,   setLastRequest]     = useState(null)
  const [toast,         setToast]           = useState(null)

  const showToast = useCallback((msg) => setToast(msg), [])

  function handleRequestSubmit(request) {
    setSelectedService(null)
    setLastRequest(request)
  }

  function handleConfirmationClose() {
    setLastRequest(null)
    showToast('Votre demande a bien été enregistrée !')
  }

  function handleCategoryChange(cat) {
    setActiveCategory(cat)
    setSearchQuery('')
  }

  const currentLabel = searchQuery
    ? `Résultats pour "${searchQuery}"`
    : categories.find((c) => c.id === activeCategory)?.label

  return (
    <div className="min-h-screen bg-cream">
      <Header searchQuery={searchQuery} onSearchChange={setSearchQuery} />

      <Hero />

      <div id="services">
        <ServiceCategories active={activeCategory} onChange={handleCategoryChange} />

        <main className="max-w-7xl mx-auto px-4 py-8">
          <div className="flex items-baseline justify-between mb-6">
            <h2 className="text-2xl font-bold text-clay-700">{currentLabel}</h2>
          </div>

          <Services
            activeCategory={activeCategory}
            searchQuery={searchQuery}
            onSelect={setSelectedService}
          />
        </main>
      </div>

      <HowItWorks />

      {/* Footer */}
      <footer id="contact" className="bg-clay-700 text-clay-100 mt-8 py-8 px-4">
        <div className="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 bg-white rounded-full flex items-center justify-center">
              <span className="text-clay-700 text-lg">🔨</span>
            </div>
            <div>
              <p className="font-bold text-white">ArtisanPro</p>
              <p className="text-xs">Vos artisans de confiance — 01 00 00 00 00</p>
            </div>
          </div>
          <p className="text-sm text-center">
            © {new Date().getFullYear()} ArtisanPro · Tous droits réservés
          </p>
          <div className="flex gap-4 text-sm">
            <a href="#" className="hover:text-white transition-colors">Mentions légales</a>
            <a href="#" className="hover:text-white transition-colors">Contact</a>
            <a href="#" className="hover:text-white transition-colors">FAQ</a>
          </div>
        </div>
      </footer>

      {/* Request Modal */}
      {selectedService && (
        <RequestModal
          item={selectedService}
          onClose={() => setSelectedService(null)}
          onSubmit={handleRequestSubmit}
        />
      )}

      {/* Confirmation */}
      {lastRequest && (
        <RequestConfirmation
          request={lastRequest}
          onClose={handleConfirmationClose}
        />
      )}

      {/* Toast */}
      {toast && <Toast message={toast} onClose={() => setToast(null)} />}
    </div>
  )
}
