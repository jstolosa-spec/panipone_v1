import { useState, useEffect } from "react";
import { 
  Wrench, 
  Zap, 
  Hammer, 
  BookOpen, 
  HeartHandshake, 
  Cpu, 
  Search,
  Star,
  CheckCircle2,
  Clock,
  ArrowRight,
  Filter
} from "lucide-react";
import { motion, AnimatePresence } from "motion/react";

export default function Marketplace() {
  const [services, setServices] = useState<any[]>([]);
  const [activeCategory, setActiveCategory] = useState("All");

  const categories = [
    { name: "All", icon: HeartHandshake },
    { name: "Plumbing", icon: Wrench },
    { name: "Electrical", icon: Zap },
    { name: "Carpentry", icon: Hammer },
    { name: "Tutoring", icon: BookOpen },
    { name: "Technical", icon: Cpu }
  ];

  useEffect(() => {
    // Sample data
    setServices([
      { id: 1, provider: "Bernardo 'Berna' Cruz", category: "Carpentry", rating: 4.9, reviews: 24, description: "Custom furniture making and home repairs. 15 years experience.", priceRange: "₱₱", status: "Available", image: "https://images.unsplash.com/photo-1621290275924-7580bd9775ff?auto=format&fit=crop&w=300&h=300&q=80" },
      { id: 2, provider: "Elena Ramos", category: "Tutoring", rating: 4.8, reviews: 15, description: "Mathematics and Science tutoring for Elementary & High School.", priceRange: "₱", status: "Busy", image: "https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=300&h=300&q=80" },
      { id: 3, provider: "Roberto 'Toring' Mallari", category: "Plumbing", rating: 4.7, reviews: 38, description: "Expert in leak detection and pipe installation. 24/7 emergency service.", priceRange: "₱₱", status: "Available", image: "https://images.unsplash.com/photo-1581244277943-fe4a9c777189?auto=format&fit=crop&w=300&h=300&q=80" },
      { id: 4, provider: "Arnel Pineda", category: "Electrical", rating: 5.0, reviews: 12, description: "Licensed electrician. Household wiring and appliance repair.", priceRange: "₱₱₱", status: "Available", image: "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=300&h=300&q=80" },
    ]);
  }, []);

  const filteredServices = activeCategory === "All" 
    ? services 
    : services.filter(s => s.category === activeCategory);

  return (
    <div className="space-y-10 pb-20">
      {/* Hero Section */}
      <div className="relative bg-slate-900 rounded-[2.5rem] p-10 sm:p-16 overflow-hidden border-b-8 border-blue-600 shadow-2xl">
        <div className="absolute inset-0 opacity-10">
          <div className="absolute top-0 right-0 w-96 h-96 bg-blue-500 rounded-full blur-[100px]"></div>
          <div className="absolute bottom-0 left-0 w-96 h-96 bg-purple-500 rounded-full blur-[100px]"></div>
        </div>
        
        <div className="relative z-10 max-w-2xl">
          <motion.div
            initial={{ opacity: 0, x: -20 }}
            animate={{ opacity: 1, x: 0 }}
          >
            <span className="text-blue-400 font-black tracking-widest uppercase text-xs mb-4 block">Barangay Panipuan Marketplace</span>
            <h2 className="text-5xl sm:text-6xl font-black text-white tracking-tighter mb-6 leading-[0.9]">Local Skills,<br/>Faster Service.</h2>
            <p className="text-slate-400 text-lg font-medium leading-relaxed mb-8">Support local professionals from our own community. Verified residents, trusted skills, and direct hiring.</p>
            
            <div className="relative group max-w-md">
              <Search className="absolute left-5 top-1/2 -translate-y-1/2 w-6 h-6 text-slate-500 group-focus-within:text-blue-400 transition-colors" />
              <input
                type="text"
                placeholder="What service do you need today?"
                className="w-full bg-white/10 border border-white/20 text-white pl-14 pr-6 py-5 rounded-[1.5rem] outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500/50 transition-all placeholder:text-slate-600 font-bold"
              />
            </div>
          </motion.div>
        </div>
      </div>

      {/* Categories */}
      <div className="flex items-center gap-4 overflow-x-auto pb-4 scrollbar-hide">
        {categories.map((cat) => (
          <button
            key={cat.name}
            onClick={() => setActiveCategory(cat.name)}
            className={`flex items-center gap-3 px-8 py-4 rounded-2xl whitespace-nowrap font-black transition-all border-2 ${
              activeCategory === cat.name 
                ? "bg-blue-600 border-blue-600 text-white shadow-xl shadow-blue-600/20 scale-105" 
                : "bg-white border-slate-100 text-slate-600 hover:border-slate-300 shadow-sm"
            }`}
          >
            <cat.icon className={`w-5 h-5 ${activeCategory === cat.name ? "text-white" : "text-slate-400"}`} />
            <span>{cat.name}</span>
          </button>
        ))}
      </div>

      {/* Service Listings */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <AnimatePresence mode="popLayout">
          {filteredServices.map((service, i) => (
            <motion.div
              layout
              initial={{ opacity: 0, scale: 0.95 }}
              animate={{ opacity: 1, scale: 1 }}
              exit={{ opacity: 0, scale: 0.95 }}
              transition={{ duration: 0.3, delay: i * 0.05 }}
              key={service.id}
              className="bg-white rounded-[2rem] p-8 border border-slate-200 shadow-sm group hover:shadow-2xl hover:shadow-slate-200/50 hover:-translate-y-2 transition-all duration-500 flex flex-col"
            >
              <div className="flex items-start justify-between mb-8">
                <div className="relative">
                  <div className="w-20 h-20 rounded-2xl overflow-hidden shadow-lg group-hover:scale-110 transition-transform duration-500 ring-4 ring-slate-50">
                    <img src={service.image} alt={service.provider} className="w-full h-full object-cover" />
                  </div>
                  <div className="absolute -bottom-2 -right-2 bg-emerald-500 p-1.5 rounded-lg border-2 border-white shadow-lg">
                    <CheckCircle2 className="w-3.5 h-3.5 text-white" />
                  </div>
                </div>
                <div className="text-right">
                  <div className="flex items-center gap-1 text-amber-500 mb-1 justify-end">
                    <Star className="w-4 h-4 fill-current" />
                    <span className="font-black text-sm">{service.rating}</span>
                  </div>
                  <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest">({service.reviews} reviews)</span>
                </div>
              </div>

              <div className="space-y-4 flex-1">
                <div>
                  <span className="text-[10px] font-black tracking-[0.2em] uppercase text-blue-600 mb-1 block">{service.category}</span>
                  <h3 className="text-2xl font-black text-slate-900 leading-tight group-hover:text-blue-600 transition-colors">{service.provider}</h3>
                </div>
                
                <p className="text-slate-500 font-medium text-sm leading-relaxed mb-6">
                  {service.description}
                </p>

                <div className="flex items-center gap-6 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                  <div className="flex flex-col">
                    <span className="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-0.5">Price Range</span>
                    <span className="font-black text-slate-900">{service.priceRange}</span>
                  </div>
                  <div className="w-px h-8 bg-slate-200"></div>
                  <div className="flex flex-col">
                    <span className="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-0.5">Availability</span>
                    <span className={`font-black text-xs ${service.status === 'Available' ? 'text-emerald-600' : 'text-amber-500'}`}>{service.status}</span>
                  </div>
                </div>
              </div>

              <button className="mt-8 w-full bg-slate-900 group-hover:bg-blue-600 text-white py-5 rounded-2xl font-black flex items-center justify-center gap-3 transition-all active:scale-95">
                <span>View Full Profile</span>
                <ArrowRight className="w-5 h-5 group-hover:translate-x-1 transition-transform" />
              </button>
            </motion.div>
          ))}
        </AnimatePresence>
      </div>

      <div className="bg-blue-600 rounded-[2rem] p-12 text-center text-white relative overflow-hidden shadow-2xl shadow-blue-600/30">
         <div className="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
            <div className="absolute top-[-50%] left-[-10%] w-[120%] h-[200%] bg-white rounded-[100%] blur-[120px]"></div>
         </div>
         <div className="relative z-10 max-w-xl mx-auto">
            <h3 className="text-4xl font-black tracking-tight mb-4 leading-tight">Got a skill you want to share with the Barangay?</h3>
            <p className="text-blue-100 font-medium mb-8 text-lg">Join 50+ other hirable residents. Start earning by serving your neighbors.</p>
            <button className="bg-white text-blue-600 px-10 py-5 rounded-2xl font-black hover:scale-105 active:scale-95 transition-all shadow-xl shadow-blue-900/10">Become A Provider</button>
         </div>
      </div>
    </div>
  );
}
