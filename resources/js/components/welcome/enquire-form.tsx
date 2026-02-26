import { FormEvent, useState } from 'react';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogDescription,
} from '@/components/ui/dialog';

type Props = {
    open: boolean;
    onOpenChange: (open: boolean) => void;
};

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

export function EnquireForm({ open, onOpenChange }: Props) {
    const [form, setForm] = useState(emptyForm);
    const [submitted, setSubmitted] = useState(false);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        setSubmitted(true);
        setTimeout(() => {
            setSubmitted(false);
            onOpenChange(false);
            setForm(emptyForm);
        }, 2500);
    };

    const inputBase =
        'w-full rounded-lg border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 text-[13px] text-slate-800 placeholder-slate-400 outline-none transition focus:border-[oklch(0.579_0.191_252)] focus:ring-2 focus:ring-[oklch(0.579_0.191_252)]/15 focus:bg-white';

    const selectBase = `${inputBase} cursor-pointer appearance-none bg-[url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E")] bg-no-repeat bg-[center_right_12px] pr-9`;

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent
                className="max-w-2xl overflow-hidden border-0 p-0 shadow-2xl [&>button]:top-3 [&>button]:right-3 [&>button]:text-white/80 [&>button]:hover:text-white"
                aria-describedby="enquire-description"
            >
                {/* Branded header strip */}
                <div className="relative overflow-hidden bg-[oklch(0.579_0.191_252)] px-6 py-5">
                    {/* Subtle decorative circles */}
                    <div className="pointer-events-none absolute -top-6 -right-6 h-24 w-24 rounded-full bg-[oklch(85.2%_0.199_91.936)]/15" />
                    <div className="pointer-events-none absolute -bottom-4 -left-4 h-16 w-16 rounded-full bg-white/5" />

                    <DialogHeader className="relative z-10 text-left">
                        <div className="mb-1 flex items-center gap-2">
                            <span className="h-1.5 w-1.5 animate-pulse rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                            <span className="text-[10.5px] font-bold tracking-widest text-[oklch(85.2%_0.199_91.936)] uppercase">
                                Admissions Open 2026–27
                            </span>
                        </div>
                        <DialogTitle className="font-display text-xl font-bold text-white">
                            Enquire Now
                        </DialogTitle>
                        <DialogDescription
                            id="enquire-description"
                            className="mt-0.5 text-sm text-white/70"
                        >
                            Fill in your details and our admissions team will
                            get in touch with you.
                        </DialogDescription>
                    </DialogHeader>
                </div>

                {/* Form body */}
                <div className="px-6 py-5">
                    {submitted ? (
                        <div className="flex flex-col items-center justify-center gap-3 py-10 text-center">
                            <div className="flex h-14 w-14 items-center justify-center rounded-full bg-[oklch(0.579_0.191_252)]">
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
                            <p className="text-base font-bold text-[oklch(0.579_0.191_252)]">
                                Thank you for your enquiry!
                            </p>
                            <p className="text-sm text-slate-500">
                                Our admissions team will contact you shortly.
                            </p>
                        </div>
                    ) : (
                        <form
                            onSubmit={handleSubmit}
                            noValidate
                            id="enquire-form"
                        >
                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {/* Name */}
                                <div className="sm:col-span-2">
                                    <input
                                        required
                                        type="text"
                                        id="enquire-name"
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

                                {/* Email */}
                                <div>
                                    <input
                                        required
                                        type="email"
                                        id="enquire-email"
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

                                {/* Mobile */}
                                <div>
                                    <input
                                        required
                                        type="tel"
                                        id="enquire-mobile"
                                        placeholder="+91 Mobile Number *"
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

                                {/* State */}
                                <div>
                                    <select
                                        required
                                        id="enquire-state"
                                        value={form.state}
                                        onChange={(e) =>
                                            setForm({
                                                ...form,
                                                state: e.target.value,
                                            })
                                        }
                                        className={selectBase}
                                    >
                                        <option value="">Select State *</option>
                                        {indianStates.map((s) => (
                                            <option key={s} value={s}>
                                                {s}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                {/* City */}
                                <div>
                                    <input
                                        required
                                        type="text"
                                        id="enquire-city"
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

                                {/* Department */}
                                <div className="sm:col-span-2">
                                    <select
                                        required
                                        id="enquire-department"
                                        value={form.department}
                                        onChange={(e) =>
                                            setForm({
                                                ...form,
                                                department: e.target.value,
                                            })
                                        }
                                        className={selectBase}
                                    >
                                        <option value="">
                                            Select Department Applying For *
                                        </option>
                                        {departments.map((d) => (
                                            <option key={d} value={d}>
                                                {d}
                                            </option>
                                        ))}
                                    </select>
                                </div>

                                {/* Course */}
                                <div className="sm:col-span-2">
                                    <select
                                        required
                                        id="enquire-course"
                                        value={form.course}
                                        onChange={(e) =>
                                            setForm({
                                                ...form,
                                                course: e.target.value,
                                            })
                                        }
                                        className={selectBase}
                                    >
                                        <option value="">
                                            Select Course / Class *
                                        </option>
                                        {courses.map((c) => (
                                            <option key={c} value={c}>
                                                {c}
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>

                            {/* Consent */}
                            <label className="mt-4 flex cursor-pointer items-start gap-2.5 text-[11.5px] leading-relaxed text-slate-500">
                                <input
                                    type="checkbox"
                                    id="enquire-consent"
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
                                I authorise VCET and its representatives to
                                Call, SMS, Email or WhatsApp me about its
                                admission process, offers and products. This
                                will override the registration on DND/NDNC. *
                            </label>

                            {/* Submit */}
                            <button
                                type="submit"
                                id="enquire-submit"
                                className="mt-5 w-full rounded-lg bg-[oklch(0.579_0.191_252)] py-3 text-[13px] font-bold tracking-widest text-white uppercase shadow-md transition hover:bg-[oklch(0.50_0.191_252)] hover:shadow-lg active:scale-[0.99]"
                            >
                                Submit Enquiry
                            </button>
                        </form>
                    )}
                </div>
            </DialogContent>
        </Dialog>
    );
}
