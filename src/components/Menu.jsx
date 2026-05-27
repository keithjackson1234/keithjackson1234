import { useRef } from 'react'
import { gsap } from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import { useGSAP } from '@gsap/react'
import { menuItems } from '../data/menu'
import MenuCard from './MenuCard'

export default function Menu({ activeCategory, searchQuery, onAddToCart }) {
  const gridRef = useRef(null)

  const filtered = menuItems.filter((item) => {
    const matchCat    = item.category === activeCategory
    const matchSearch = item.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                        item.description.toLowerCase().includes(searchQuery.toLowerCase())
    return matchCat && matchSearch
  })

  // ScrollTrigger.batch — re-runs whenever category or query changes.
  // revertOnUpdate kills previous triggers before re-creating them.
  useGSAP(() => {
    if (!gridRef.current) return
    const cards = gridRef.current.querySelectorAll('.menu-card-item')
    if (cards.length === 0) return

    // Set initial hidden state synchronously (useLayoutEffect timing → no flash)
    gsap.set(cards, { autoAlpha: 0, y: 40 })

    ScrollTrigger.batch(cards, {
      start: 'top 92%',
      onEnter: (batch) =>
        gsap.to(batch, {
          autoAlpha: 1,
          y: 0,
          duration: 0.5,
          stagger: 0.08,
          ease: 'power2.out',
          overwrite: true,
        }),
      onLeaveBack: (batch) =>
        gsap.set(batch, { autoAlpha: 0, y: 40 }),
    })

    // Refresh so ScrollTrigger recalculates positions after the new DOM paint
    ScrollTrigger.refresh()
  }, {
    scope: gridRef,
    dependencies: [activeCategory, searchQuery],
    revertOnUpdate: true,
  })

  if (filtered.length === 0) {
    return (
      <div className="text-center py-20 text-gray-400">
        <div className="text-5xl mb-4">🔍</div>
        <p className="text-lg font-medium">Aucun produit trouvé</p>
        <p className="text-sm mt-1">Essayez un autre terme de recherche</p>
      </div>
    )
  }

  return (
    <div ref={gridRef} className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
      {filtered.map((item) => (
        <div key={item.id} className="menu-card-item">
          <MenuCard item={item} onAddToCart={onAddToCart} />
        </div>
      ))}
    </div>
  )
}
