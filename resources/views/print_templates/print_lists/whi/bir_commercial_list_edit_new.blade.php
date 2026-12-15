@if ( $detail->asNew)
<div class="modal fade" id="birCommercialEditNew{{  $detail->asNew->id }}" tabindex="-1" aria-labelledby="birCommercialEditLabel" aria-hidden="true">
    <form method="POST" id="birCommercial" action="{{ url('edit_new_invoice/' . $detail->asNew->id) }}" autocomplete="off">
      @csrf
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="birCommercialEditLabel">BIR Commercial Invoice</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    {{-- @foreach ( $detail->dln1 as $arDetail) --}}
                    <label >Date:</label>
                    <input name="invoice_date" class="form-control" type="date" value="{{ \Carbon\Carbon::parse(optional($detail->asNew)->invoice_date)->format('Y-m-d') }}">
                    {{-- @endforeach --}}
                </div>
                <div class="col-md-6">
                    <label >Tentative Date:</label>
                    <input name="NoDate" class="form-control" type="text" value="{{  $detail->asNew->NoDate }}">
                </div>
                <div class="col-md-6">
                    <label >Invoice Number:</label>
                    <input name="InvoiceNumber" class="form-control" type="text" value="{{  $detail->asNew->InvoiceNumber }}">
                </div>
                <div class="col-md-6">
                    <label >Sold To:</label>
                    <input name="Client" class="form-control" type="text" value="{{  $detail->asNew->SoldTo }}">
                </div>
                <div class="col-md-12">
                    <label>Address</label>
                    <input name="ClientAddress" class="form-control" type="text" value="{{  $detail->asNew->Address }}">
                </div>
                {{-- <div class="col-md-6">
                    <label>TIN</label>
                    <input name="Tin" class="form-control" type="text" value="{{  $detail->asNew->Tin }}">
                </div>
                <div class="col-md-6">
                    <label>Business Style</label>
                    <input name="BusinessStyle" class="form-control" type="text" value="{{  $detail->asNew->BusinessStyle }}">
                </div> --}}
                <div class="col-md-6">
                    <label>Buyer's PO No.</label>
                    <input name="BuyersPo" class="form-control" type="text" value="{{  $detail->asNew->BuyersPo }}">
                </div>
                <div class="col-md-6">
                    <label>Buyer's Ref No.</label>
                    <input name="BuyersRef" class="form-control" type="text" value="{{  $detail->asNew->BuyersRef }}">
                </div>
                <div class="col-md-6">
                    <label>Sales Contract No.</label>
                    <input name="SalesContract" class="form-control" type="text" value="{{  $detail->asNew->SalesContract }}">
                </div>
                <div class="col-md-6">
                    <label>TIN</label>
                    <input name="Tin" class="form-control" type="text" value="{{ $detail->asNew->Tin }}">
                </div>
                {{-- <div class="col-md-6">
                    <label>OSCA/PWD ID No.</label>
                    <input name="OscaPwd" class="form-control" type="text" value="{{  $detail->asNew->OscaPwd }}">
                </div>
                <div class="col-md-6">
                    <label>SC/PWD ID No.</label>
                    <input name="ScPwd" class="form-control" type="text" value="{{  $detail->asNew->ScPwd }}">
                </div> --}}
            </div>      
            <input type="hidden" name="deleted_products" id="deleted_products">
            <div class="row" id="productContainerEdit{{ $detail->asNew->id }}">
            @foreach ($detail->asNew->products as $index => $product)
                <div class="product-row row col-md-12 mb-3" id="product_row_{{ $index }}">
                   <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <h3 style="font-weight:bold; text-decoration: underline;">Product</h3>

                    <button type="button"
                            class="btn btn-danger btn-sm deleteProductBtn"
                            data-id="{{ $product->id }}"
                            data-index="{{ $index }}">
                        Delete
                    </button>
                </div>
                <div class="col-md-12">
                    <input name="product_id[]" class="form-control" type="hidden" value="{{  $product->id }}">
                </div>
                <div class="col-md-4">
                    <label>Description</label>
                    <input name="Description[]" class="form-control" type="text" value="{{ $product->Description }}">
                </div>
                <div class="col-md-4">
                    <label>Supplier Code</label>
                    <input name="SupplierCode[]" class="form-control" type="text" value="{{ $product->SupplierCode }}">
                </div>
                <div class="col-md-1">
                    <label>Cur</label>
                    <input name="DocCur[]" class="form-control" type="text" value="{{ $detail->DocCur }}">
                </div>
                <div class="col-md-2">
                    <label>Pkg</label>
                    <input name="Packing[]" class="form-control" type="text" value="{{ $product->Packing }}">
                </div>
                <div class="col-md-1">
                    <label>UoM</label>
                    <input name="Uom[]" class="form-control" type="text" value="{{ $product->Uom }}">
                </div>
                <div class="col-md-2">
                    <label>Unit</label>
                    {{-- <input class="form-control" name="Unit[]"type="text" value="{{ !empty($product->Quantity) && !empty($product->Packing) && $product->Packing != 0 ? number_format($product->Quantity / $product->Packing, 2) : '' }}"> --}}
                    <input class="form-control" name="Unit[]"type="text" value="{{ $product->Unit}}">
                </div>
                <div class="col-md-1">
                    <label>UoM</label>
                    <input class="form-control" name="printUom[]" type="text" value="{{ $product->printUom}}">
                </div>
                <div class="col-md-3">
                    <label>Quantity</label>
                    <input class="form-control" name="Quantity[]" type="text" value="{{ number_format($product->Quantity,2) }}">
                </div>
                <div class="col-md-2">
                    <label>Unit Price</label>
                    <input class="form-control" type="text" name="UnitPrice[]" value="{{ $product->UnitPrice}}">
                </div>
                <div class="col-md-4">
                    <label>Amount</label>
                    <input class="form-control" name="Amount[]" type="text" value="{{ number_format($product->Amount, 2) }}" >
                </div>
                </div>
            @endforeach
        </div>
        <div class="col-md-12 mt-3" style="padding: 20px;">
            <button type="button" class="btn btn-primary" id="addRowButtonEdit{{ $detail->asNew->id }}" >Add Row</button>
        </div>
            <div class="row">
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Withholding Tax</label>
                        <input
                            name="WithholdingTax"
                            class="form-control"
                            type="number"
                            step="0.01"
                            min="0"
                            value="{{ $detail->asNew->Witholding_tax }}"
                        >
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="">Remarks</label>
                    <textarea name="Remarks" class="form-control" rows="10">
                        {{ $detail->asNew->Remarks }}
                    </textarea>
                </div>
                <div class="col-md-6">
                    <label for="">Remark 2</label>
                    <textarea name="RemarksTwo" class="form-control" rows="10">
                        {{ $detail->asNew->RemarksTwo }}
                    </textarea>
                </div>
                <div class="col-md-12">
                    <label for="">Payment Instruction</label>
                    <textarea name="PaymentInstruction" class="form-control" rows="10">
                        {{ $detail->asNew->PaymentInstruction }}
                    </textarea>
                </div>
            </div> 
            <div class="col-md-6">
                <label>Date of Shipment</label>
                <input id="DateOfShipmentEdit{{ $detail->asNew->id }}" name="DateOfShipment" class="form-control" type="date" value="{{ \Carbon\Carbon::parse(optional($detail->asNew)->DateOfShipment)->format('Y-m-d') }}">
            </div>
            <div class="col-md-6">
                <label>Payment Terms</label>
                <input id="PaymentTermManualEdit{{ $detail->asNew->id }}" name="PaymentTermManual" class="form-control" type="number" value="{{ $detail->asNew->PaymentTermManual }}">
            </div>
            <div class="col-md-6">
                <label>Port of Loading</label>
                <input name="PortOfLoading" class="form-control" type="text" value="{{ $detail->asNew->PortOfLoading }}">
            </div>
            <div class="col-md-6">
                <label>Port of Destination</label>
                <input name="PortOfDestination" class="form-control" type="text" value="{{ $detail->asNew->PortOfDestination }}">
            </div>
            <div class="col-md-6">
                <label>Mode of Shipment</label>
                <input name="ModeOfShipment" class="form-control" type="text" value="{{ $detail->asNew->ModeOfShipment }}">
            </div>
            <div class="col-md-6">
                <label>Terms of Delivery</label>
                <input name="TermsOfDelivery" class="form-control" type="text" value="{{ $detail->asNew->TermsOfDelivery }}">
            </div>
            <div class="col-md-6">
                <label>Fedder Vessel</label>
                <input name="FedderVessel" class="form-control" type="text" value="{{ $detail->asNew->FedderVessel }}">
            </div>
            <div class="col-md-6">
                <label>Ocean Vessel</label>
                <input name="OceanVessel" class="form-control" type="text" value="{{ $detail->asNew->OceanVessel }}">
            </div>
            <div class="col-md-6">
                <label>Bill of Lading No.</label>
                <input name="BillOfLading" class="form-control" type="text" value="{{ $detail->asNew->BillOfLading }}">
            </div>
            <div class="col-md-6">
                <label>Container No.</label>
                <input name="ContainerNo" class="form-control" type="text" value="{{ $detail->asNew->ContainerNo }}">
            </div>
            <div class="col-md-6">
                <label>Seal No.</label>
                <input name="SealNo" class="form-control" type="text" value="{{ $detail->asNew->SealNo }}">
            </div>
            <div class="col-md-6">
                <label>Terms of Payment</label>
                <input name="TermsOfPayment" class="form-control" type="text" value="{{ $detail->asNew->TermsOfPayment }}">
            </div>
            <div class="col-md-6">
                <label>Invoice Due Date</label>
                <input id="InvoiceDueDateEdit{{ $detail->asNew->id }}" name="InvoiceDueDate" class="form-control" type="date" value="{{ optional($detail->asNew)->InvoiceDueDate ? \Carbon\Carbon::parse(optional($detail->asNew)->InvoiceDueDate)->format('Y-m-d') : '' }}">
            </div> 
            <div class="col-md-6" style="margin-top:20px">
                <input type="checkbox" name="ShowSignature" class="form-check-input" value="{{ $detail->asNew->ShowSignature }}" 
                    {{ $detail->asNew->ShowSignature == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="ShowSignature">
                    Show Signature
                </label>
            </div> 
            <div class="row">
                <div class="col-md-10">
                    <label for="">PHREX</label>
                    <textarea name="Phrex" class="form-control" rows="7">
                        {{ $detail->asNew->Phrex }}
                    </textarea>
                </div>
                <div class="col-md-2">
                    <input type="checkbox" name="ShowPhrex" class="form-check-input" value="{{ $detail->asNew->ShowPhrex }}" 
                    {{ $detail->asNew->ShowPhrex == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="ShowPhrex">
                        Show
                    </label>
                </div>
            </div>             
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Ok</button>
          </div>
        </div>
      </div>
    </form>
    </div>

    <script>
        document.getElementById('addRowButtonEdit{{ $detail->asNew->id }}').addEventListener('click', function () {
            const productContainer = document.getElementById('productContainerEdit{{ $detail->asNew->id }}');
            
            const newRow = `
            <div class="product-row">
                <div class="col-md-12 row"><h3 style="font-weight:bold; text-decoration: underline;">Product</h5></div> 
                <div class="col-md-12">
                    <input name="product_id[]" class="form-control" type="hidden" value="">
                </div>
                <div class="col-md-4">
                    <label>Description</label>
                    <input name="Description[]" class="form-control" type="text" value="">
                </div>
                <div class="col-md-4">
                    <label>Supplier Code</label>
                    <input name="SupplierCode[]" class="form-control" type="text" value="">
                </div>
                <div class="col-md-1">
                    <label>Cur</label>
                    <input name="DocCur[]" class="form-control" type="text" value="">
                </div>
                <div class="col-md-2">
                    <label>Pkg</label>
                    <input name="Packing[]" class="form-control" type="text" value="">
                </div>
                <div class="col-md-1">
                    <label>UoM</label>
                    <input name="Uom[]" class="form-control" type="text" value="">
                </div>
                <div class="col-md-2">
                    <label>Unit</label>
                    <input class="form-control" type="text" value="">
                </div>
                <div class="col-md-1">
                    <label>UoM</label>
                    <input class="form-control" name="printUom[]" type="text" value="">
                </div>
                <div class="col-md-3">
                    <label>Quantity</label>
                    <input class="form-control" name="Quantity[]" type="text" value="">
                </div>
                <div class="col-md-2">
                    <label>Unit Price</label>
                    <input class="form-control" type="text" name="UnitPrice[]" value="">
                </div>
                <div class="col-md-4">
                    <label>Amount</label>
                    <input class="form-control" name="Amount[]" type="text" value="">
                </div>
                <div class="col-md-12 text-end mt-2">
                    <button type="button" class="btn btn-danger delete-row">Delete</button>
                </div>
            </div>
            `;
    
            productContainer.insertAdjacentHTML('beforeend', newRow);
            const deleteButtons = productContainer.querySelectorAll('.delete-row');
            deleteButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    button.closest('.product-row').remove();
                });
            });
        });
    
        document.querySelectorAll('.delete-row').forEach((button) => {
            button.addEventListener('click', function () {
                button.closest('.product-row').remove();
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const shipmentInput = document.getElementById("DateOfShipmentEdit{{ $detail->asNew->id }}");
            const paymentInput  = document.getElementById("PaymentTermManualEdit{{ $detail->asNew->id }}");
            const dueDateInput  = document.getElementById("InvoiceDueDateEdit{{ $detail->asNew->id }}");
  
            if (shipmentInput && paymentInput && dueDateInput) {
                function calculateDueDate() {
                    let shipmentDate = new Date(shipmentInput.value);
                    let terms = parseInt(paymentInput.value) || 0;

                    if (!isNaN(shipmentDate.getTime())) {
                        shipmentDate.setDate(shipmentDate.getDate() + terms);
                        dueDateInput.value = shipmentDate.toISOString().split('T')[0];
                    }
                }

                shipmentInput.addEventListener("change", calculateDueDate);
                paymentInput.addEventListener("input", calculateDueDate);
            }
        });

        let deletedProducts = [];

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('deleteProductBtn')) {

                let id = e.target.dataset.id;
                let index = e.target.dataset.index;

                document.getElementById("product_row_" + index).remove();

                if (id) {
                    deletedProducts.push(id);
                }

                document.getElementById('deleted_products').value = JSON.stringify(deletedProducts);
            }
        });
    
    </script>
@endif

