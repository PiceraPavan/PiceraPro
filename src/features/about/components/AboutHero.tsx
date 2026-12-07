export const AboutHero = () => {
  return (
    <section className="relative h-dvh flex items-center pt-32 pb-20 overflow-hidden bg-background">
      <div className="container px-4 mx-auto text-center">
        <div className="max-w-4xl mx-auto">
          <span className="inline-block px-4 py-1.5 mb-6 text-[10px] font-black tracking-widest uppercase rounded-full bg-primary/10 text-primary animate-in fade-in slide-in-from-bottom-4 duration-1000">
            Since 2019
          </span>
          <h1 className="text-5xl md:text-7xl font-black mb-8 tracking-tight text-foreground animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-200">
            Professional <br /> <strong className="text-primary mr-4">Photo</strong>&
            <strong className="text-primary ml-4">Video</strong> Editing
            <br /> Services
          </h1>
          <p className="text-xl text-muted-foreground leading-relaxed mb-10 max-w-2xl mx-auto animate-in fade-in slide-in-from-bottom-12 duration-1000 delay-500">
            We transform ordinary images into high-impact visual assets. From
            flawless portrait and wedding retouching to real estate enhancements
            and e-commerce product editing, we deliver technical excellence in
            every pixel.
          </p>
        </div>
      </div>
    </section>
  );
};
