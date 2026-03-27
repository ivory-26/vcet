const fs = require('fs');
const path = '../vcet.edu.in/pages/departments/DeptAIDS.tsx';
let content = fs.readFileSync(path, 'utf8');

// Replace DAB Members
content = content.replace(
  /const members = \[[\s\S]*?\];/,
  `const staticMembers = [
              { sr: 1, name: 'Dr. Rakesh Himte', designation: 'Principal', org: 'VCET, Vasai', role: 'Chairman', tag: 'internal' },
              { sr: 2, name: 'Dr. Vikas Gupta', designation: 'Dean Academics', org: 'VCET, Vasai', role: 'Dean', tag: 'internal' },
              { sr: 3, name: 'Dr. Tattwadarshi P. N.', designation: 'HOD, AI-DS', org: 'VCET, Vasai', role: 'HOD', tag: 'internal' },
              { sr: 4, name: 'Mrs. Sejal D\\'mello', designation: 'Deputy HOD', org: 'VCET, Vasai', role: 'Secretary', tag: 'internal' },
              { sr: 5, name: 'Mrs. Sneha Yadav', designation: 'Assistant Professor', org: 'VCET, Vasai', role: 'Faculty Representative', tag: 'internal' },
              { sr: 6, name: 'Ms. Neha Raut', designation: 'Assistant Professor', org: 'VCET, Vasai', role: 'Faculty Representative', tag: 'internal' },
              { sr: 7, name: 'Ms. Vibhavari Nagarhalli', designation: 'Director & Head Sales for insurance in India Geography', org: 'TCS', role: 'Industry Representative', tag: 'industry' },
              { sr: 8, name: 'Mr. Roshan Shetty', designation: 'CEO', org: 'CitiusCloud Services LLP', role: 'Industry Representative', tag: 'industry' },
              { sr: 9, name: 'Ms. Payal Doshi', designation: 'Director', org: 'Prime Softech Solutions Pvt. Ltd', role: 'Industry Representative', tag: 'industry' },
              { sr: 10, name: 'Mr. Akshay Bharambe', designation: 'CEO, Founder', org: 'ParkingPal', role: 'Industry Representative', tag: 'industry' },
              { sr: 11, name: 'Mr. Narendra Shekokar', designation: 'Professor, HOD, IOT & Cyber Security Department', org: 'Dwarkadas J. Sangavi College of Engineering', role: 'Academic Representative', tag: 'academic' },
              { sr: 12, name: 'Mrs. Alka Arora', designation: 'Parent', org: 'VCET, Vasai', role: 'Parent Representative', tag: 'parent' },
            ];
            const members = department?.content?.dabMembers?.length ? department.content.dabMembers.map((m, i) => ({ sr: i + 1, name: m.name || '-', designation: m.designation || '-', org: m.organization || '-', role: '-', tag: 'internal' })) : staticMembers;`
);

// Replace Students Achievements Link
content = content.replace(
  /\{activeId === 'student-achievements' && \([\s\S]*?<\/section>\s*\)\}/,
  `{activeId === 'student-achievements' && (
            <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100">
              <div className="flex items-center gap-3 mb-4">
                <span className="w-8 h-px bg-brand-gold" />
                <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
              </div>
              <h3 className="text-2xl font-bold text-brand-navy mb-5 relative inline-block">Student Achievements<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
              <div className="space-y-3">
                {department?.content?.studentAchievements?.length ? department.content.studentAchievements.map((ach, idx) => (
                  <a key={idx} href={resolveApiUrl(ach.pdf) || '#'} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>{ach.title || \`Achievement \${idx + 1}\`}</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )) : (
                  <a href="https://vcet.edu.in/wp-content/uploads/2025/08/AIDS-students-Achievement-24-25.pdf" target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>Student Achievements 2024-25</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )}
              </div>
            </section>
          )}`
);

// Replace Toppers
content = content.replace(
  /\{activeId === 'toppers' && \(\(\) => \{[\s\S]*?return \([\s\S]*?Toppers: 24-25[\s\S]*?<\/section>\s*\);\s*\}\)\(\)\}/,
  `{activeId === 'toppers' && (() => {
            const staticToppers = [
              { name: 'Dnyanesh panchal', year: '2024-25', cgpa: '10 SGPI' },
              { name: 'Priyanka bhandari', year: '2024-25', cgpa: '9.87 SGPI' },
              { name: 'Mohammed Ali Jaffari', year: '2024-25', cgpa: '9.3 SGPI' },
            ];
            const toppers = department?.content?.toppers?.length ? department.content.toppers : staticToppers;
            return (
              <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100 space-y-8">
                <div className="flex items-center gap-3 mb-4">
                  <span className="w-8 h-px bg-brand-gold" />
                  <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
                </div>
                <h3 className="text-2xl font-bold text-brand-navy relative inline-block">Toppers<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
                
                <div>
                  <h4 className="text-base font-bold text-brand-navy mb-3">Student Toppers</h4>
                  <div className="overflow-x-auto">
                    <table className="w-full text-sm">
                      <thead>
                        <tr className="bg-brand-navy text-white">
                          <th className="px-4 py-3 text-left">Name</th>
                          <th className="px-4 py-3 text-left">Year</th>
                          <th className="px-4 py-3 text-left">CGPA</th>
                        </tr>
                      </thead>
                      <tbody>
                        {toppers.map((t, i) => (
                          <tr key={\`topper-\${i}\`} className="border-t border-slate-100">
                            <td className="px-4 py-3 text-slate-600">{t.name || '-'}</td>
                            <td className="px-4 py-3 text-slate-600">{t.year || '-'}</td>
                            <td className="px-4 py-3 text-slate-600">{t.cgpa || '-'}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              </section>
            );
          })()}`
);

// Replace Syllabus
content = content.replace(
  /\{activeId === 'syllabus' && \(\(\) => \{[\s\S]*?return \([\s\S]*?<\/section>\s*\);\s*\}\)\(\)\}/,
  `{activeId === 'syllabus' && (() => {
            const staticLinks = [
              { label: 'SYLLABUS Revised 2019-20 (SE)', url: 'https://vcet.edu.in/wp-content/uploads/2021/11/Computer_SE_New_8_Branch_R2019_1.7.2021-1.pdf' },
              { label: 'SYLLABUS Revised 2019-20 (TE)', url: 'https://vcet.edu.in/wp-content/uploads/2022/08/T.E._AI_ML_DS_DE_R2019.pdf' },
              { label: 'SYLLABUS Revised 2019-20 (BE)', url: 'https://vcet.edu.in/wp-content/uploads/2023/07/BE_CSE_AIML__CSE_DS__AI_DS_AI_ML_DE.pdf' },
              { label: 'Honours & Minor Degree Program', url: 'https://vcet.edu.in/wp-content/uploads/2023/07/BE_CSE_AIML__CSE_DS__AI_DS_AI_ML_DE.pdf' },
              { label: 'PO PSO CO', url: 'https://vcet.edu.in/wp-content/uploads/2023/11/2.6.1_Rev-2019_AIDS_Syllabus-.pdf' },
            ];
            const links = department?.content?.syllabus?.length ? department.content.syllabus.map(s => ({ label: s.title, url: resolveApiUrl(s.pdf) || '#' })) : staticLinks;
            return (
              <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100">
                <div className="flex items-center gap-3 mb-4">
                  <span className="w-8 h-px bg-brand-gold" />
                  <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
                </div>
                <h3 className="text-2xl font-bold text-brand-navy mb-5 relative inline-block">Syllabus<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
                <div className="space-y-3">
                  {links.map((item, idx) => (
                    <a key={idx} href={item.url} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                      <span>{item.label || \`Syllabus \${idx + 1}\`}</span>
                      <i className="ph ph-arrow-up-right text-brand-gold" />
                    </a>
                  ))}
                </div>
              </section>
            );
          })()}`
);

// Replace Patent
content = content.replace(
  /\{activeId === 'patent' && \([\s\S]*?<\/section>\s*\)\}/,
  `{activeId === 'patent' && (
            <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100">
              <div className="flex items-center gap-3 mb-4">
                <span className="w-8 h-px bg-brand-gold" />
                <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
              </div>
              <h3 className="text-2xl font-bold text-brand-navy mb-5 relative inline-block">Patent / Copyrights<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
              <div className="space-y-3">
                {department?.content?.patents?.length ? department.content.patents.map((p, idx) => (
                  <a key={idx} href={resolveApiUrl(p.pdf) || '#'} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>{p.title || \`Patent \${idx + 1}\`}</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )) : (
                  <a href="https://vcet.edu.in/wp-content/uploads/2025/08/AIDS-Copyright-2024-25.pdf" target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>Copyrights 2024-25</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )}
              </div>
            </section>
          )}`
);

// Replace MoU
content = content.replace(
  /\{activeId === 'mou' && \([\s\S]*?<\/section>\s*\)\}/,
  `{activeId === 'mou' && (
            <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100">
              <div className="flex items-center gap-3 mb-4">
                <span className="w-8 h-px bg-brand-gold" />
                <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
              </div>
              <h3 className="text-2xl font-bold text-brand-navy mb-5 relative inline-block">MoU<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
              <div className="space-y-3">
                {department?.content?.mous?.length ? department.content.mous.map((m, idx) => (
                  <a key={idx} href={resolveApiUrl(m.pdf) || '#'} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>{m.organization || \`MoU \${idx + 1}\`}</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )) : (
                  <a href="https://vcet.edu.in/wp-content/uploads/2025/08/AIDS-MoU-2024-25.pdf" target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                    <span>MoU 2024-25</span>
                    <i className="ph ph-arrow-up-right text-brand-gold" />
                  </a>
                )}
              </div>
            </section>
          )}`
);

// Replace Newsletter
content = content.replace(
  /\{activeId === 'newsletter' && \(\(\) => \{[\s\S]*?return \([\s\S]*?<\/section>\s*\);\s*\}\)\(\)\}/,
  `{activeId === 'newsletter' && (() => {
            const staticLinks = [
              { label: 'NEWSLETTER (EVEN SEM 2025)', url: 'https://vcet.edu.in/wp-content/uploads/2025/08/Newsletter-Even-2025.pdf' },
              { label: 'NEWSLETTER (ODD SEM 2024)', url: 'https://vcet.edu.in/wp-content/uploads/2025/08/Newsletter-Odd-2024.pdf' },
              { label: 'NEWSLETTER (EVEN SEM 2024)', url: 'https://vcet.edu.in/wp-content/uploads/2024/06/Add-a-subheading_20240403_153124_0000.pdf' },
            ];
            const links = department?.content?.newsletter?.length ? department.content.newsletter.map(n => ({ label: n.title, url: resolveApiUrl(n.link) || '#' })) : staticLinks;
            return (
              <section className="reveal bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-100">
                <div className="flex items-center gap-3 mb-4">
                  <span className="w-8 h-px bg-brand-gold" />
                  <span className="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-gold">AI &amp; Data Science</span>
                </div>
                <h3 className="text-2xl font-bold text-brand-navy mb-5 relative inline-block">Magazine / Newsletter<span className="absolute -bottom-2 left-0 w-12 h-1 bg-brand-gold rounded-full" /></h3>
                <div className="space-y-3">
                  {links.map((item, idx) => (
                    <a key={idx} href={item.url} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-brand-navy hover:border-brand-gold hover:bg-brand-navylight transition-colors">
                      <span>{item.label || \`Newsletter \${idx + 1}\`}</span>
                      <i className="ph ph-arrow-up-right text-brand-gold" />
                    </a>
                  ))}
                </div>
              </section>
            );
          })()}`
);

fs.writeFileSync(path, content);
console.log("Replaced successfully!");