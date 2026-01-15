<?php

namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	 
	
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'status',
        'google_id',
        'facebook_id',
        'address',
        'phone',
        'avatar',
        'debt',
        'olddebt',
		'address',
        'customer_note',
        'json_params'
    ];
	/**/
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['is_super_user'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'json_params' => 'object',
        'json_profiles' => 'object',
    ];

    /**
     * Add a mutator to ensure hashed passwords
     */
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public static function getUsers($params)
    {
        $query = User::select('users.*')
            ->when(!empty($params['keyword']), function ($query) use ($params) {
                $keyword = $params['keyword'];
                return $query->where(function ($where) use ($keyword) {
                    return $where->where('users.name', 'like', '%' . $keyword . '%')
                        ->orWhere('users.email', 'like', '%' . $keyword . '%')
						->orWhere('users.username', 'like', '%' . $keyword . '%')
                        ->orWhere('users.phone', 'like', '%' . $keyword . '%');
                });
            })
            ->when(!empty($params['user_type']), function ($query) use ($params) {
                return $query->where('users.user_type', $params['user_type']);
            })
            ->when(!empty($params['status']), function ($query) use ($params) {
                return $query->where('users.status', $params['status']);
            })
            ->when(!empty($params['id']), function ($query) use ($params) {
                return $query->where('users.id', $params['id']);
            })
            ->when(!empty($params['created_at_from']), function ($query) use ($params) {
                $query->where('users.created_at', '>=', $params['created_at_from']);
            })
            ->when(!empty($params['created_at_to']), function ($query) use ($params) {
                $query->where('users.created_at', '<=', $params['created_at_to']);
            });
            
        if (!empty($params['order_by'])) {
            if (is_array($params['order_by'])) {
                foreach ($params['order_by'] as $key => $value) {
                    $query->orderBy('users.' . $key, $value);
                }
            } else {
                $query->orderByRaw('users.' . $params['order_by'] . ' desc');
            }
        } else {
            $query->orderByRaw('users.id DESC, users.status ASC');
        }

        return $query;
    }
}
