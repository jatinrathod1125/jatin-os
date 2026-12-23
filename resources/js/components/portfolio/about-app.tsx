import {
    ArrowUpRight,
    Cpu,
    FolderGit2,
    Mail,
    MapPin,
    Sparkles,
} from 'lucide-react';
import type { PortfolioSkill, Profile } from '@/components/portfolio/types';

export function AboutApp({
    profile,
    skills,
}: {
    profile: Profile;
    skills: PortfolioSkill[];
}) {
    const categories = Object.groupBy(skills, (skill) => skill.category);
    // Older seeded settings may still say "Jatin" / hello@jatin.dev; the
    // public identity is fixed here so first paint is always correct.
    const name =
        profile.owner_name && profile.owner_name !== 'Jatin'
            ? profile.owner_name
            : 'Jatin Rathod';
    const email =
        profile.contact_email && profile.contact_email !== 'hello@jatin.dev'
            ? profile.contact_email
            : 'jmrathod1125@gmail.com';

    return (
        <div className="p-5 sm:p-7">
            <div className="grid min-w-0 gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
                <section className="min-w-0">
                    <div className="flex items-start gap-4">
                        <img
                            src="/images/jatin.jpg"
                            alt="Jatin Rathod"
                            width={112}
                            height={112}
                            className="size-24 shrink-0 rounded-2xl border border-cyan-300/25 object-cover object-top shadow-[0_0_35px_rgba(34,211,238,0.18)] sm:size-28"
                        />
                        <div className="min-w-0">
                            <div className="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-400/25 bg-cyan-400/8 px-3 py-1 text-xs text-cyan-300">
                                <Sparkles className="size-3.5 shrink-0" />
                                <span className="truncate">
                                    {profile.availability ??
                                        'Available for new opportunities'}
                                </span>
                            </div>
                            <p className="font-mono text-[11px] tracking-[0.24em] text-cyan-300">
                                {profile.role ?? 'FULL-STACK DEVELOPER'}
                            </p>
                            <h2 className="mt-2 text-3xl font-semibold text-white">
                                {name}
                            </h2>
                        </div>
                    </div>
                    <p className="mt-5 text-sm leading-7 text-slate-300">
                        {profile.intro}
                    </p>
                    <div className="mt-5 flex items-center gap-2 text-sm text-slate-400">
                        <MapPin className="size-4 shrink-0 text-cyan-300" />
                        {profile.location ?? 'India / Remote'}
                    </div>
                    <div className="mt-6 flex flex-wrap gap-3">
                        <a
                            href="https://github.com/jatinrathod1125"
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex items-center gap-2 rounded-lg bg-cyan-400 px-4 py-2 text-sm font-medium text-[#03111b] transition hover:bg-cyan-300"
                        >
                            <FolderGit2 className="size-4" />
                            GitHub
                            <ArrowUpRight className="size-4" />
                        </a>
                        <a
                            href={`mailto:${email}`}
                            className="inline-flex items-center gap-2 rounded-lg border border-white/12 px-4 py-2 text-sm text-slate-200 transition hover:border-cyan-300/35 hover:text-cyan-200"
                        >
                            <Mail className="size-4" />
                            {email}
                        </a>
                    </div>
                </section>
                <section className="min-w-0 rounded-2xl border border-white/8 bg-white/[0.025] p-4">
                    <p className="mb-4 flex items-center gap-2 font-mono text-[10px] tracking-[0.24em] text-slate-500">
                        <Cpu className="size-3.5" />
                        CAPABILITY MATRIX
                    </p>
                    <div className="space-y-5">
                        {Object.entries(categories).map(
                            ([category, entries]) => (
                                <div key={category}>
                                    <p className="mb-2 text-xs font-medium text-slate-400">
                                        {category}
                                    </p>
                                    <div className="space-y-3">
                                        {(entries ?? []).map((skill) => (
                                            <div key={skill.id}>
                                                <div className="mb-1.5 flex items-baseline justify-between gap-3 text-xs">
                                                    <span className="text-slate-200">
                                                        {skill.name}
                                                    </span>
                                                    {skill.summary && (
                                                        <span className="truncate text-right text-slate-500">
                                                            {skill.summary}
                                                        </span>
                                                    )}
                                                </div>
                                                <div
                                                    className="h-1.5 rounded-full bg-white/8"
                                                    role="progressbar"
                                                    aria-label={skill.name}
                                                    aria-valuenow={skill.level}
                                                    aria-valuemin={0}
                                                    aria-valuemax={100}
                                                >
                                                    <div
                                                        className="h-full rounded-full bg-gradient-to-r from-cyan-400 to-violet-400"
                                                        style={{
                                                            width: `${skill.level}%`,
                                                        }}
                                                    />
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ),
                        )}
                    </div>
                </section>
            </div>
        </div>
    );
}
