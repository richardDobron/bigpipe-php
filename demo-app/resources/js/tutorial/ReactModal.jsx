import React from "react";

export default class ReactModal extends React.Component {
    render() {
        return <div className="modal-body">
            <div className="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 className="text-lg font-medium leading-6 text-ink">Applicant Information</h3>
                    <p className="mt-1 max-w-2xl text-sm text-muted">Personal details and application.</p>
                </div>
                <div>
                    <button type="button" className="close text-xl" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
            <div className="border-t border-line">
                <dl>
                    <div className="bg-tint px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt className="text-sm font-medium text-muted">Full name</dt>
                        <dd className="mt-1 text-sm text-ink sm:col-span-2 sm:mt-0">{this.props.full_name}</dd>
                    </div>
                    <div className="bg-card px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt className="text-sm font-medium text-muted">Application for</dt>
                        <dd className="mt-1 text-sm text-ink sm:col-span-2 sm:mt-0">{this.props.job_title}</dd>
                    </div>
                    <div className="bg-tint px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt className="text-sm font-medium text-muted">Email address</dt>
                        <dd className="mt-1 text-sm text-ink sm:col-span-2 sm:mt-0">{this.props.email_address}</dd>
                    </div>
                    <div className="bg-card px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt className="text-sm font-medium text-muted">Salary expectation</dt>
                        <dd className="mt-1 text-sm text-ink sm:col-span-2 sm:mt-0">{this.props.expected_salary}</dd>
                    </div>
                </dl>
            </div>
        </div>;
    }
}
