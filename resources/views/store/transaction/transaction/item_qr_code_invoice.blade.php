<table class="table">
  <tbody>
    @foreach($page_data['results'] as $result)
    <tr>
      <td>
        <img src="{{url(website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$result->qr_code)}}" style="width:200px;"><br>
        <small>{{$result->issue_code}}</small>
      </td>
      
    </tr>
    @endforeach
  </tbody>
</table>