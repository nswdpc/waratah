<% if $Top.IsLandingPage %>
    <div class="nsw-container">
<% end_if %>

<section class="nsw-section" data-type="searchresults">

<% if $UseAdvancedSearch %>

    <%-- Search page with filter form on left, results on right --%>

    <div class="nsw-grid">
        <div class="nsw-col nsw-col-4">
            <% if $Form %>
                <% with $Form %>
                    <% include NSWDPC/Waratah/AdvancedSearch %>
                <% end_with %>
            <% end_if %>
        </div>

        <div class="nsw-col nsw-col-8">
            <% include NSWDPC/Waratah/Results Results=$Results, SearchQuery=$SearchQuery %>
        </div>
    </div>

<% else %>

    <%-- Simple search page with filter form at top, results under --%>

    <% if $Form %>
        <% with $Form %>
            <% include NSWDPC/Waratah/SimpleSearch %>
        <% end_with %>
    <% end_if %>

    <% include NSWDPC/Waratah/Results Results=$Results, SearchQuery=$SearchQuery %>


<% end_if %>

</section>

<% if $Top.IsLandingPage %>
    </div>
<% end_if %>
