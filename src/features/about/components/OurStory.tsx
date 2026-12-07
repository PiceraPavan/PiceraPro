import React from "react";

const milestones = [
  {
    date: "2018",
    title: "PicEra Pro Founded",
    description: "Born during challenging times as a small service-driven initiative with a relentless pursuit of quality."
  },
  {
    date: "2021",
    title: "Global Reach",
    description: "Expanded our operations to serve international photographers, real estate agents, and e-commerce giants."
  },
  {
    date: "Today",
    title: "Delivered to 1000+ Clients",
    description: "A leading name in digital artistry, delivering perfection at value for clients across the globe."
  }
];

export const OurStory = () => {
  return (
    <section className="py-24 bg-white dark:bg-transparent overflow-hidden">
      <div className="container px-4 mx-auto">
        <div className="mb-16 text-center lg:text-left">
          <h2 className="text-4xl font-black mb-4 tracking-tight">Our Journey</h2>
          <p className="text-muted-foreground max-w-2xl">A timeline of resilience, mastery, and a commitment to visual excellence.</p>
        </div>

        <div className="relative">
          {/* Horizontal Line - Hidden on small screens, shown on lg */}
          <div className="absolute top-[10px] left-0 w-full h-px bg-border hidden lg:block" />

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 relative">
            {milestones.map((milestone, index) => (
              <div key={index} className="group relative">
                {/* Timeline Dot & Date */}
                <div className="flex items-center gap-3 mb-5">
                  <div className="w-2 h-2 rounded-full bg-primary relative z-10 ring-4 ring-background group-hover:scale-150 transition-transform duration-300" />
                  <span className="text-sm font-black text-primary uppercase tracking-widest bg-background px-2 relative z-10">
                    {milestone.date}
                  </span>
                </div>

                {/* Content */}
                <h3 className="text-xl font-black mb-4 tracking-tight group-hover:text-primary transition-colors duration-300">
                  {milestone.title}
                </h3>
                <p className="text-muted-foreground leading-relaxed">
                  {milestone.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};
