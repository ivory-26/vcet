import { FormEvent, useState } from 'react';
import { ChevronLeft } from 'lucide-react';

const departments = [
    'Computer Engineering',
    'Computer Science & Engineering (Data Science)',
    'Information Technology',
    'AI & Data Science',
    'Mechanical Engineering',
    'Electronics & Telecommunication Engineering',
    'Civil Engineering',
    'First Year Engineering',
    'MMS (MBA)',
];

const courses = ['B.E.', 'M.E.', 'MBA', 'M.Sc.'];

const indianStates = [
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chhattisgarh',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal',
    'Delhi',
    'Jammu & Kashmir',
    'Ladakh',
];

const emptyForm = {
    name: '',
    email: '',
    mobile: '+91 ',
    state: '',
    city: '',
    department: '',
    course: '',
    authorized: false,
};

export function HeroEnquireForm({ onClose }: { onClose?: () => void }) {
    const [form, setForm] = useState(emptyForm);
    const [submitted, setSubmitted] = useState(false);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        setSubmitted(true);
        setTimeout(() => {
            setSubmitted(false);
            setForm(emptyForm);
        }, 2500);
    };

    const inputBase =
        'w-full rounded-xl border border-white/25 bg-white/8 px-4 py-3 text-[14px] text-white placeholder-white/50 outline-none transition focus:border-white/60 focus:ring-2 focus:ring-white/20 focus:bg-white/12';

    const selectBase = `${inputBase} cursor-pointer appearance-none bg-[url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E")] bg-no-repeat bg-[center_right_14px] pr-10`;

    return (
        <div className="flex h-[560px] w-full flex-col overflow-hidden rounded-2xl border border-white/15 bg-white/10 shadow-2xl backdrop-blur-md">
            {/* Header */}
            <div className="flex shrink-0 items-center justify-between border-b border-white/10 bg-black/25 px-6 py-4">
                {onClose ? (
                    <button
                        onClick={onClose}
                        type="button"
                        className="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[oklch(0.579_0.191_252)] shadow-md transition-all hover:scale-110 hover:brightness-110"
                        aria-label="Close form"
                    >
                        <ChevronLeft className="-ml-0.5 h-6 w-6 text-white" />
                    </button>
                ) : (
                    <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[oklch(0.579_0.191_252)] shadow-md">
                        <svg
                            className="h-5 w-5 text-white"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="2.5"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                            />
                        </svg>
                    </span>
                )}
                <div className="text-right">
                    <h3 className="font-display text-[17px] leading-tight font-bold text-white">
                        Enquire Now
                    </h3>
                    <p className="text-[11px] font-semibold tracking-widest text-white/55 uppercase">
                        Admissions Open 2026–27
                    </p>
                </div>
            </div>

            {/* Scrollable body */}
            <div className="flex-1 overflow-y-auto px-6 py-5">
                {submitted ? (
                    <div className="flex h-full flex-col items-center justify-center gap-4 text-center">
                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-white/20">
                            <svg
                                className="h-7 w-7 text-white"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2.5"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>
                        </div>
                        <p className="text-lg font-bold text-white">
                            Thank you!
                        </p>
                        <p className="text-sm text-white/70">
                            Our admissions team will contact you shortly.
                        </p>
                    </div>
                ) : (
                    <form
                        onSubmit={handleSubmit}
                        noValidate
                        className="space-y-3.5"
                    >
                        <div className="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div className="sm:col-span-2">
                                <input
                                    required
                                    type="text"
                                    placeholder="Full Name *"
                                    value={form.name}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            name: e.target.value,
                                        })
                                    }
                                    className={inputBase}
                                />
                            </div>
                            <div>
                                <input
                                    required
                                    type="email"
                                    placeholder="Email Address *"
                                    value={form.email}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            email: e.target.value,
                                        })
                                    }
                                    className={inputBase}
                                />
                            </div>
                            <div>
                                <input
                                    required
                                    type="tel"
                                    placeholder="+91 Mobile *"
                                    value={form.mobile}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            mobile: e.target.value,
                                        })
                                    }
                                    className={inputBase}
                                />
                            </div>
                            <div>
                                <select
                                    required
                                    value={form.state}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            state: e.target.value,
                                        })
                                    }
                                    className={selectBase}
                                >
                                    <option
                                        value=""
                                        className="bg-slate-900 text-slate-800"
                                    >
                                        Select State *
                                    </option>
                                    {indianStates.map((s) => (
                                        <option
                                            key={s}
                                            value={s}
                                            className="bg-slate-900 text-slate-800"
                                        >
                                            {s}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <input
                                    required
                                    type="text"
                                    placeholder="City *"
                                    value={form.city}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            city: e.target.value,
                                        })
                                    }
                                    className={inputBase}
                                />
                            </div>
                            <div className="sm:col-span-2">
                                <select
                                    required
                                    value={form.department}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            department: e.target.value,
                                        })
                                    }
                                    className={selectBase}
                                >
                                    <option
                                        value=""
                                        className="bg-slate-900 text-slate-800"
                                    >
                                        Select Department *
                                    </option>
                                    {departments.map((d) => (
                                        <option
                                            key={d}
                                            value={d}
                                            className="bg-slate-900 text-slate-800"
                                        >
                                            {d}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="sm:col-span-2">
                                <select
                                    required
                                    value={form.course}
                                    onChange={(e) =>
                                        setForm({
                                            ...form,
                                            course: e.target.value,
                                        })
                                    }
                                    className={selectBase}
                                >
                                    <option
                                        value=""
                                        className="bg-slate-900 text-slate-800"
                                    >
                                        Select Course *
                                    </option>
                                    {courses.map((c) => (
                                        <option
                                            key={c}
                                            value={c}
                                            className="bg-slate-900 text-slate-800"
                                        >
                                            {c}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <label className="flex cursor-pointer items-start gap-2.5 text-[12px] leading-snug text-white/65">
                            <input
                                type="checkbox"
                                required
                                checked={form.authorized}
                                onChange={(e) =>
                                    setForm({
                                        ...form,
                                        authorized: e.target.checked,
                                    })
                                }
                                className="mt-0.5 h-3.5 w-3.5 shrink-0 accent-[oklch(0.579_0.191_252)]"
                            />
                            I authorise VCET to contact me via Call, SMS, Email
                            or WhatsApp regarding admissions. *
                        </label>

                        <button
                            type="submit"
                            className="w-full rounded-xl border border-white/25 bg-white/15 py-3 text-[14px] font-bold tracking-widest text-white uppercase transition hover:bg-white/25 active:scale-[0.99]"
                        >
                            Submit Enquiry
                        </button>
                    </form>
                )}
            </div>
        </div>
    );
}
