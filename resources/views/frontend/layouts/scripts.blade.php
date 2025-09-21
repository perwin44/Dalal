<script>
        

    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

    

        $('.shopping-cart-form').on('submit', function(e) {
              e.preventDefault();
              let formData = $(this).serialize();

              $.ajax({
              method: 'POST',
              data: formData,
              url: "{{ route('add-to-cart') }}",
              success: function(data) {
                
                  if(data.status === 'success'){
                      getCartCount()
                      fetchSidebarCartProducts()
                      $('.mini_cart_actions').removeClass('d-none');
                       // Show detailed success message
                      notyf.success(`${data.message}`);
                } else if (data.status === 'error'){
                    notyf.error(`${data.message}`);
                }
              },
              error: function(data) {
                notyf.error('An error occurred while adding to cart');
                console.error(xhr.responseText);
              }
          })
      })

      function getCartCount() {
          $.ajax({
              method: 'GET',
              url: "{{ route('cart-count') }}",
              success: function(data) {
                  $('#cart_count_mobile').text(data);
                  $('#cart_count_desktop').text(data);

              },
              error: function(data) {

              }
          })
      }

      function fetchSidebarCartProducts() {
          $.ajax({
              method: 'GET',
              url: "{{ route('cart-products') }}",
              success: function(data) {
                  console.log(data);
                  $('.mini_cart_wrapper').html("");
                  var html = '';
                  for (let item in data) {
                      let product = data[item];
                      html += `
                           <li class="list-group-item d-flex justify-content-between lh-sm">
                          <div>
                         <h6 class="my-0"><a href="{{ url('product-detail') }}/${product.options.slug}">${product.name}</a></h6>
                         <small class="text-body-secondary">Quantity: ${product.qty}</small>
                         <br>
                         <small class="text-body-secondary">Variants Total: $${product.options.variants_total}</small>                          
                         </div>
                        <span class="text-body-secondary">$${product.price}</span>
                      </li>
                      `
                  }

                  $('.mini_cart_wrapper').html(html);

                  getSidebarCartSubtoal();
                  
              },
              error: function(data) {
               
              }
          })
      }


       // get sidebar cart sub total
       function getSidebarCartSubtoal() {
          $.ajax({
              method: 'GET',
              url: "{{ route('cart.sidebar-product-total') }}",
              success: function(data) {
                  $('#mini_cart_subtotal').text("$" + data);
                  
              },
              error: function(data) {
                
              }
          })
      }


       // add product to wishlist
$('.btn-wishlist').on('click', function(e){
    e.preventDefault();
    let id = $(this).data('id');

    $.ajax({
        method: 'GET',
        url: "{{route('wishlist.store')}}",
        data: {id:id},
        success:function(data){
            if(data.status === 'success'){
                $('#wishlist_count').text(data.count)
                notyf.success(`${data.message}`);
            }else if(data.status === 'error'){
                notyf.error(`${data.message}`);
            }
        },
        error: function(data){
            console.log(data);
        }
    })
})

     });


      
    </script>