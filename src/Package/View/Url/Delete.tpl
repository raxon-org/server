{{$response = Package.Raxon.Server:Url:delete(flags(), options())}}
{{$response|>object:'json'}}