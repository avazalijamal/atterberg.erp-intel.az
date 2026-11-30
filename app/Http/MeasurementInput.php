<?php
namespace App\Http;

final class MeasurementInput
{
    public static function rules(string $prefix = ''): array
    {
        $rules = [
            'll' => 'sometimes|array|max:50',
            'll.*' => 'required|array:x,m0,m1,m2,cup,excluded,reason',
            'll.*.x' => 'required|numeric|min:0.000001|max:10000',
            'll.*.excluded' => 'sometimes|boolean',
            'll.*.reason' => 'required_if:ll.*.excluded,true,1|nullable|string|max:500',
            'll.*.cup' => 'nullable|string|max:50',
            'pl' => 'sometimes|array|max:50',
            'pl.*' => 'required|array:m0,m1,m2,cup',
            'pl.*.cup' => 'nullable|string|max:50',
            'pl_status' => 'sometimes|in:measured,np,not_tested,invalid',
            'natural' => 'nullable|numeric|min:0|max:100000',
            'natural_masses' => 'sometimes|array:m0,m1,m2|required_array_keys:m0,m1,m2',
            'clay' => 'nullable|numeric|between:0,100',
            'sieve10' => 'required_with:sieve40,sieve200|nullable|numeric|between:0,100',
            'sieve40' => 'required_with:sieve10,sieve200|nullable|numeric|between:0,100',
            'sieve200' => 'required_with:sieve10,sieve40|nullable|numeric|between:0,100',
            'shrinkage' => 'sometimes|array:mw,md,vw,vd,rho|required_array_keys:mw,md,vw,vd,rho',
            'metadata' => 'sometimes|array:preparation,sieve_size,observation',
            'metadata.preparation' => 'nullable|in:wet,dry',
            'metadata.sieve_size' => 'nullable|numeric|between:0.001,100',
            'metadata.observation' => 'nullable|string|max:4000',
        ];
        foreach (['ll.*', 'pl.*', 'natural_masses'] as $group) {
            foreach (['m0','m1','m2'] as $mass) {
                $rules["$group.$mass"] = "required_with:$group|numeric|min:0|max:1000000";
            }
        }
        foreach (['mw','md','vw','vd','rho'] as $key) {
            $rules["shrinkage.$key"] = 'required_with:shrinkage|numeric|between:0.000001,1000000';
        }
        $prefixed = [];
        foreach ($rules as $key => $rule) {
            $prefixed[$prefix.$key] = preg_replace_callback('/(required_(?:with|if):)([^|]+)/', function ($match) use ($prefix) {
                $fields = explode(',', $match[2]);
                foreach ($fields as $i => &$field) {
                    if ($i === 0 || $match[1] === 'required_with:') $field = $prefix.$field;
                }
                return $match[1].implode(',', $fields);
            }, $rule);
        }
        return $prefixed;
    }
}
