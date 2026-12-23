import { Link } from '@inertiajs/react';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="dark relative flex min-h-svh flex-col items-center justify-center gap-6 overflow-hidden bg-[#030812] p-6 text-slate-100 md:p-10">
            <div className="os-grid absolute inset-0 opacity-40" />
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_68%_18%,rgba(124,58,237,0.19),transparent_30%),radial-gradient(circle_at_25%_74%,rgba(6,182,212,0.18),transparent_33%)]" />
            <div className="relative w-full max-w-sm rounded-2xl border border-white/12 bg-[#071221]/92 p-6 shadow-[0_28px_80px_rgba(0,0,0,0.5),0_0_35px_rgba(15,216,255,0.07)] backdrop-blur-2xl sm:p-8">
                <div className="flex flex-col gap-8">
                    <div className="flex flex-col items-center gap-4">
                        <Link
                            href={home()}
                            className="flex flex-col items-center gap-3 font-medium"
                        >
                            <span className="grid size-14 place-items-center rounded-2xl border border-cyan-400/30 bg-cyan-400/8 text-xl font-semibold tracking-tighter text-cyan-300 shadow-[0_0_50px_rgba(34,211,238,0.18)]">
                                JO
                            </span>
                            <span className="font-mono text-[11px] tracking-[0.28em] text-slate-400">
                                JATIN_OS
                            </span>
                            <span className="sr-only">{title}</span>
                        </Link>

                        <div className="space-y-2 text-center">
                            <h1 className="text-xl font-medium text-white">
                                {title}
                            </h1>
                            <p className="text-center text-sm text-slate-400">
                                {description}
                            </p>
                        </div>
                    </div>
                    {children}
                </div>
            </div>
        </div>
    );
}
