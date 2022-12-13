<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title w-100 d-flex justify-content-between align-items-center">
                <h3 class="card-label">
                    Disclosure Statement & Acknowledgment Receipt
                </h3>
                <div class="dropdown dropdown-inline">
                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                        <i class="ki ki-bold-more-ver"></i>
                    </a>
    
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                        <ul class="navi navi-hover">
                            <li class="navi-item">
                                <a href="{{ route('loans.printDisclosureReceipt') }}" target="_blank"
                                    class="navi-link cursor-pointer" title="Edit claim">
                                    <span class="navi-icon mr-1"><i class="la la-download"></i></span>
                                    <span class="navi-text">Download</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div>
                <div class="row">
                    <div class="col-6 border-right">
                        <div class="card card-custom mb-10 p-5">
                            <table
                                class="no-footer dtr-inline">
                                <tbody>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Deductions
                                            </span>
                                        </td>
                                        <td>
                                            <select name="#" id="#"
                                                class="form-control w-100 @error('#') is-invalid @enderror">
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Amount
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 50%;">
                                        </td>
                                        <td class="pt-5 text-right">
                                            <span class="rounded-md">
                                                <button
                                                    class="rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                                    Add
                                                </button>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="border-top my-5"></div>

                            <table class="no-footer dtr-inline mt-5">
                                <tbody>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Loan Processing Fee:
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xl">
                                                @money('1000' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                VAT:
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xl">
                                                @money('200' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Insurance:
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xl">
                                                @money('533' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Notary Fee:
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xl">
                                                @money('50' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Lawyer's Fee:
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xl">
                                                @money('600' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="card card-custom mb-10 p-5">
                            <table
                                class="no-footer dtr-inline">
                                <tbody>
                                    <tr> 
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Net Proceeds
                                            </span>
                                        </td>
                                        <td style="width: 50%;"> 
                                            <span class="text-xl">
                                                @money('100000' ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 50%;">
                                            <span class="text-xl">
                                                Received By:
                                            </span>
                                        </td>
                                        <td class="flex">
                                            <input type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                            <span class="rounded-md ml-2">
                                                <button
                                                    class="rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                                    <i class="fa fa-check text-white"></i>
                                                </button>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="border-top my-5"></div>

                            <table class="no-footer dtr-inline mt-5">
                            <tbody>
                                <tr> 
                                    <td>
                                        <h4>
                                            Upload Document <a href="#" class="text-sm italic">(Download Form)</a>
                                        </h4>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                        <a href="#" class="text-xl">Filename 1</a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                        <a href="#" class="text-xl">Filename 2</a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 50%;">
                                        <a href="#" class="text-xl">Filename 3</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>